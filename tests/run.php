<?php

declare(strict_types=1);

// Request tests for the generated client.
//
// Starts PHP's built-in web server with tests/server.php, sends real HTTP requests
// through RebillyApi\Client, and checks both what the server received and what the
// client returned. Run it with `composer test` after `composer install`.

use RebillyApi\ApiError;
use RebillyApi\Client;
use RebillyApi\ClientFactory;
use RebillyApi\Config;
use RebillyApi\ContactObject;
use RebillyApi\Customer;
use RebillyApi\Servers;

$autoload = __DIR__ . '/../vendor/autoload.php';
if (!is_file($autoload)) {
    fwrite(STDERR, "vendor/autoload.php is missing. Run `composer install` first.\n");
    exit(2);
}
require $autoload;

// ─── Stub server ───

$probe = stream_socket_server('tcp://127.0.0.1:0');
if ($probe === false) {
    fwrite(STDERR, "Could not find a free port.\n");
    exit(2);
}
$address = (string) stream_socket_get_name($probe, false);
fclose($probe);
$port = (int) substr($address, (int) strrpos($address, ':') + 1);

$requestLog = (string) tempnam(sys_get_temp_dir(), 'rebilly-requests-');
$serverOutput = (string) tempnam(sys_get_temp_dir(), 'rebilly-server-');

$server = proc_open(
    [PHP_BINARY, '-S', '127.0.0.1:' . $port, __DIR__ . '/server.php'],
    [['file', '/dev/null', 'r'], ['file', $serverOutput, 'a'], ['file', $serverOutput, 'a']],
    $pipes,
    __DIR__,
    ['REQUEST_LOG' => $requestLog] + getenv(),
);
if ($server === false) {
    fwrite(STDERR, "Could not start the stub server.\n");
    exit(2);
}

register_shutdown_function(static function () use ($server, $requestLog, $serverOutput): void {
    proc_terminate($server);
    proc_close($server);
    foreach ([$requestLog, $requestLog . '.flaky', $serverOutput] as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
});

$deadline = microtime(true) + 10;
while (true) {
    $connection = @fsockopen('127.0.0.1', $port, $errorCode, $errorMessage, 0.2);
    if ($connection !== false) {
        fclose($connection);
        break;
    }
    if (microtime(true) > $deadline) {
        fwrite(STDERR, "The stub server did not start:\n" . file_get_contents($serverOutput) . "\n");
        exit(2);
    }
    usleep(50_000);
}

// ─── Helpers ───

/**
 * The requests the stub server received since the last call.
 *
 * @return list<array{method: string, uri: string, headers: array<string, string>, body: string}>
 */
function receivedRequests(string $requestLog): array
{
    $lines = array_filter(explode("\n", (string) file_get_contents($requestLog)));
    file_put_contents($requestLog, '');

    return array_values(array_map(static fn (string $line): array => json_decode($line, true), $lines));
}

function same(mixed $expected, mixed $actual, string $what): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(sprintf(
            "%s\n      expected: %s\n      actual:   %s",
            $what,
            var_export($expected, true),
            var_export($actual, true),
        ));
    }
}

/** The configuration of a client. The client keeps it private. */
function configOf(Client $client): Config
{
    return (new ReflectionProperty(Client::class, 'config'))->getValue($client);
}

$organizationUrl = 'http://127.0.0.1:' . $port . '/organizations/test-org';
$newClient = static fn (array $retry = ['attempts' => 1]): Client => new Client(new Config(
    serverUrl: $organizationUrl,
    auth: ['apiKey' => ['SecretApiKey' => 'sk_test_123']],
    timeout: 5.0,
    retry: $retry,
));
$client = $newClient();

// ─── Tests ───

$tests = [];

$tests['reads one resource and sends the secret key'] = static function () use ($client, $requestLog): void {
    $customer = $client->getCustomer('cus_123', expand: 'website');

    $requests = receivedRequests($requestLog);
    same(1, count($requests), 'number of requests');
    same('GET', $requests[0]['method'], 'method');
    same('/organizations/test-org/customers/cus_123?expand=website', $requests[0]['uri'], 'URI');
    same('sk_test_123', $requests[0]['headers']['reb-apikey'] ?? null, 'REB-APIKEY header');
    same(false, isset($requests[0]['headers']['authorization']), 'Authorization header is sent');

    same(Customer::class, $customer::class, 'result class');
    same('cus_123', $customer->id, 'customer ID');
    same('web_1', $customer->websiteId, 'website ID');
    same(ContactObject::class, get_debug_type($customer->primaryAddress), 'primary address class');
    same('John', $customer->primaryAddress?->firstName, 'first name');
};

$tests['encodes a path parameter'] = static function () use ($client, $requestLog): void {
    $customer = $client->getCustomer('a/b');

    $requests = receivedRequests($requestLog);
    same('/organizations/test-org/customers/a%2Fb', $requests[0]['uri'], 'URI');
    same('a/b', $customer->id, 'customer ID');
};

$tests['creates a resource from a model'] = static function () use ($client, $requestLog): void {
    $customer = $client->postCustomer(
        new Customer(
            websiteId: 'web_1',
            primaryAddress: new ContactObject(firstName: 'John', lastName: 'Doe'),
        ),
        idempotencyKey: 'key-1',
    );

    $requests = receivedRequests($requestLog);
    same(1, count($requests), 'number of requests');
    same('POST', $requests[0]['method'], 'method');
    same('/organizations/test-org/customers', $requests[0]['uri'], 'URI');
    same('application/json', $requests[0]['headers']['content-type'] ?? null, 'Content-Type header');
    same('key-1', $requests[0]['headers']['idempotency-key'] ?? null, 'Idempotency-Key header');
    same(
        ['websiteId' => 'web_1', 'primaryAddress' => ['firstName' => 'John', 'lastName' => 'Doe']],
        json_decode($requests[0]['body'], true),
        'request body, without the properties that were not set',
    );

    same('cus_new', $customer->id, 'customer ID');
    same('Doe', $customer->primaryAddress?->lastName, 'last name');
};

$tests['lists resources and reads the pagination headers'] = static function () use ($client, $requestLog): void {
    $customers = $client->getCustomerCollection(limit: 2, offset: 0);

    $requests = receivedRequests($requestLog);
    same('/organizations/test-org/customers?limit=2&offset=0', $requests[0]['uri'], 'URI');
    same(2, count($customers), 'number of customers');
    same(Customer::class, $customers[0]::class, 'item class');
    same('cus_2', $customers[1]->id, 'second customer ID');

    $page = $client->getCustomerCollectionWithHeaders(limit: 2);
    receivedRequests($requestLog);
    same(200, $page->status, 'status');
    same(2, count($page->data), 'number of customers in the page');
    same(
        ['paginationTotal' => 5, 'paginationLimit' => 2, 'paginationOffset' => 0],
        $page->headers,
        'pagination headers',
    );
};

$tests['throws ApiError with the decoded body'] = static function () use ($client, $requestLog): void {
    try {
        $client->postCustomer(new Customer());
    } catch (ApiError $error) {
        receivedRequests($requestLog);
        same(422, $error->status, 'status');
        same('Validation failed', $error->body['title'] ?? null, 'error title');
        same('websiteId', $error->body['invalidFields'][0]['field'] ?? null, 'invalid field');

        return;
    }

    throw new RuntimeException('postCustomer() did not throw.');
};

$tests['throws ApiError for a missing resource'] = static function () use ($client, $requestLog): void {
    try {
        $client->getCustomer('cus_missing');
    } catch (ApiError $error) {
        receivedRequests($requestLog);
        same(404, $error->status, 'status');

        return;
    }

    throw new RuntimeException('getCustomer() did not throw.');
};

$tests['deletes a resource'] = static function () use ($client, $requestLog): void {
    $client->deleteCustomer('cus_123');

    $requests = receivedRequests($requestLog);
    same('DELETE', $requests[0]['method'], 'method');
    same('/organizations/test-org/customers/cus_123', $requests[0]['uri'], 'URI');
};

$tests['retries a GET after a 503'] = static function () use ($newClient, $requestLog): void {
    $customer = $newClient(['attempts' => 2, 'delay' => 0.01])->getCustomer('cus_flaky');

    same(2, count(receivedRequests($requestLog)), 'number of requests');
    same('cus_flaky', $customer->id, 'customer ID');
};

$tests['builds the server URLs'] = static function (): void {
    same('https://api.rebilly.com/organizations/org_1', Servers::liveServer('org_1'), 'live server');
    same('https://api-sandbox.rebilly.com/organizations/org_1', Servers::sandboxServer('org_1'), 'sandbox server');
};

$tests['the factory sets the server, the secret key, and the options'] = static function (): void {
    $live = configOf(ClientFactory::create('org_1', 'sk_live_123'));
    same('https://api.rebilly.com/organizations/org_1', $live->serverUrl, 'live server');
    same(['apiKey' => ['SecretApiKey' => 'sk_live_123']], $live->auth, 'credentials');
    same(null, $live->timeout, 'default timeout');
    same([], $live->retry, 'default retry');

    $sandbox = configOf(ClientFactory::create(
        'org 1',
        'sk_sandbox_123',
        sandbox: true,
        timeout: 10.0,
        retry: ['attempts' => 1],
    ));
    same('https://api-sandbox.rebilly.com/organizations/org%201', $sandbox->serverUrl, 'sandbox server');
    same(10.0, $sandbox->timeout, 'timeout');
    same(['attempts' => 1], $sandbox->retry, 'retry');
};

$tests['the factory rejects an organization ID or secret key that it cannot send'] = static function (): void {
    $invalid = [
        'an empty organization ID' => ['', 'sk_test_123'],
        'the organization ID "."' => ['.', 'sk_test_123'],
        'the organization ID ".."' => ['..', 'sk_test_123'],
        'a blank secret key' => ['org_1', ' '],
        'a secret key that ends with a line break' => ['org_1', "sk_test_123\n"],
        'a secret key with a line break inside' => ['org_1', "sk_test_123\r\nX-Injected: yes"],
    ];

    foreach ($invalid as $what => [$organizationId, $secretKey]) {
        try {
            ClientFactory::create($organizationId, $secretKey);
        } catch (InvalidArgumentException) {
            continue;
        }

        throw new RuntimeException('create() did not throw for ' . $what . '.');
    }
};

$tests['a client from the factory sends the SDK user agent'] = static function () use (
    $organizationUrl,
    $requestLog,
): void {
    $client = ClientFactory::create('test-org', 'sk_test_123', timeout: 5.0, retry: ['attempts' => 1]);
    // Send the request to the stub server.
    configOf($client)->serverUrl = $organizationUrl;

    $client->getCustomer('cus_123', headers: ['user-agent' => 'caller']);

    $requests = receivedRequests($requestLog);
    same(1, count($requests), 'number of requests');
    same('sk_test_123', $requests[0]['headers']['reb-apikey'] ?? null, 'REB-APIKEY header');

    $userAgent = (string) ($requests[0]['headers']['user-agent'] ?? '');
    same(
        1,
        preg_match('{^RebillySDK/PHP-SDK \S+ \(platform-ver=(\S+); os=\S+; machine=\S+\)$}', $userAgent, $match),
        'format of the User-Agent header: ' . $userAgent,
    );
    same(PHP_VERSION, $match[1] ?? null, 'PHP version in the User-Agent header');
};

// These tests run with this package as the root package, where Composer reports the
// checked-out branch. So the version of an installed package is passed in here.
$tests['the user agent reports a version that starts with 4.'] = static function (): void {
    $reportedVersion = new ReflectionMethod(ClientFactory::class, 'reportedVersion');

    same('4.x-dev', $reportedVersion->invoke(null, 'v4.x-dev'), 'installed from the v4.x branch');
    same('4.0.0-alpha.1', $reportedVersion->invoke(null, '4.0.0-alpha.1'), 'installed from a tag');
    same('4.x', $reportedVersion->invoke(null, null), 'not installed with Composer');
};

$failed = 0;
foreach ($tests as $name => $test) {
    try {
        receivedRequests($requestLog);
        $test();
        echo "  ok    {$name}\n";
    } catch (Throwable $error) {
        $failed++;
        echo "  FAIL  {$name}\n      " . $error::class . ': ' . $error->getMessage() . "\n";
    }
}

echo sprintf("\n%d tests, %d failed, PHP %s\n", count($tests), $failed, PHP_VERSION);
exit($failed === 0 ? 0 : 1);
