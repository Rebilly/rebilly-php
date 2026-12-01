<?php

declare(strict_types=1);

// Router for PHP's built-in web server, started by tests/run.php.
// It appends every request it receives to the file named in REQUEST_LOG, one JSON
// object per line, and answers with a canned response.

$logFile = getenv('REQUEST_LOG');
if ($logFile === false || $logFile === '') {
    http_response_code(500);
    echo 'REQUEST_LOG is not set';

    return;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$path = (string) parse_url($uri, PHP_URL_PATH);
$body = (string) file_get_contents('php://input');

$headers = [];
foreach (getallheaders() as $name => $value) {
    $headers[strtolower((string) $name)] = $value;
}

file_put_contents(
    $logFile,
    json_encode(['method' => $method, 'uri' => $uri, 'headers' => $headers, 'body' => $body]) . "\n",
    FILE_APPEND | LOCK_EX,
);

/** @param array<string, string> $responseHeaders */
$respond = static function (int $status, mixed $json = null, array $responseHeaders = []): void {
    http_response_code($status);
    foreach ($responseHeaders as $name => $value) {
        header($name . ': ' . $value);
    }
    if ($json !== null) {
        header('Content-Type: application/json');
        echo json_encode($json);
    }
};

// The client is configured with a server URL that ends in /organizations/{id}.
$route = $method . ' ' . preg_replace('#^/organizations/[^/]+#', '', $path);

if ($route === 'GET /customers/cus_123') {
    $respond(200, [
        'id' => 'cus_123',
        'websiteId' => 'web_1',
        'primaryAddress' => ['firstName' => 'John', 'lastName' => 'Doe'],
    ]);

    return;
}

if ($route === 'GET /customers/a%2Fb') {
    $respond(200, ['id' => 'a/b']);

    return;
}

if ($route === 'GET /customers') {
    $respond(
        200,
        [['id' => 'cus_1'], ['id' => 'cus_2']],
        ['Pagination-Total' => '5', 'Pagination-Limit' => '2', 'Pagination-Offset' => '0'],
    );

    return;
}

if ($route === 'POST /customers') {
    $customer = json_decode($body, true);
    if (!is_array($customer) || !isset($customer['websiteId'])) {
        $respond(422, [
            'status' => 422,
            'title' => 'Validation failed',
            'invalidFields' => [['field' => 'websiteId', 'message' => 'This value is required.']],
        ]);

        return;
    }
    $respond(201, ['id' => 'cus_new'] + $customer);

    return;
}

if ($route === 'DELETE /customers/cus_123') {
    $respond(204);

    return;
}

// Fails once, then succeeds: the client retries a GET after a 503.
if ($route === 'GET /customers/cus_flaky') {
    $marker = $logFile . '.flaky';
    if (!is_file($marker)) {
        touch($marker);
        $respond(503, ['status' => 503, 'title' => 'Service unavailable']);

        return;
    }
    $respond(200, ['id' => 'cus_flaky']);

    return;
}

$respond(404, ['status' => 404, 'title' => 'Not found']);
