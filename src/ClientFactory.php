<?php

declare(strict_types=1);

namespace RebillyApi;

use Composer\InstalledVersions;

/**
 * Creates a client for the Rebilly API from an organization ID and a secret key.
 *
 * This file is written by hand. The automated client update replaces only client.php.
 */
final class ClientFactory
{
    private const PACKAGE = 'rebilly/client-php';

    /** Reported when Composer cannot tell which version is installed. */
    private const UNKNOWN_VERSION = '4.x';

    /**
     * @param bool $sandbox true to call the sandbox environment, false to call the live one
     * @param float|null $timeout the time limit of one attempt in seconds, or null for no limit
     * @param array{attempts?: int, delay?: float, strategy?: 'exponential'|'fixed', retryOn?: callable} $retry
     *     `attempts` is how many times a request is sent, 3 by default
     */
    public static function create(
        string $organizationId,
        string $secretKey,
        bool $sandbox = false,
        ?float $timeout = null,
        array $retry = [],
    ): Client {
        if (trim($organizationId) === '') {
            throw new \InvalidArgumentException('Pass a non-empty organization ID.');
        }
        // curl removes dot segments from a URL, so `..` would take `/organizations` out of the path.
        if ($organizationId === '.' || $organizationId === '..') {
            throw new \InvalidArgumentException('The organization ID must not be "." or "..".');
        }
        if (trim($secretKey) === '') {
            throw new \InvalidArgumentException('Pass a non-empty secret key.');
        }
        // The key is sent as a header value, and a line break would end the header.
        if (preg_match('/[\r\n]/', $secretKey) === 1) {
            throw new \InvalidArgumentException('The secret key must not contain a line break.');
        }

        $organization = rawurlencode($organizationId);

        return new Client(new Config(
            serverUrl: $sandbox ? Servers::sandboxServer($organization) : Servers::liveServer($organization),
            auth: ['apiKey' => ['SecretApiKey' => $secretKey]],
            timeout: $timeout,
            retry: $retry,
            middleware: [self::userAgentMiddleware()],
        ));
    }

    /** Sets the `User-Agent` header of every request. */
    private static function userAgentMiddleware(): \Closure
    {
        $userAgent = self::userAgent();

        return static function (array $request, callable $next) use ($userAgent): array {
            // Header names are case-insensitive: drop a caller's `user-agent` so that only one is sent.
            foreach (array_keys($request['headers'] ?? []) as $name) {
                if (strtolower((string) $name) === 'user-agent') {
                    unset($request['headers'][$name]);
                }
            }
            $request['headers']['User-Agent'] = $userAgent;

            return $next($request);
        };
    }

    /** For example, `RebillySDK/PHP-SDK 4.x-dev (platform-ver=8.3.14; os=Linux_6.8.0; machine=x86_64)`. */
    private static function userAgent(): string
    {
        $uname = static fn (string $mode): string => function_exists('php_uname')
            ? (@php_uname($mode) ?: 'unknown')
            : 'unknown';

        return sprintf(
            'RebillySDK/PHP-SDK %s (platform-ver=%s; os=%s; machine=%s)',
            self::reportedVersion(self::installedVersion()),
            PHP_VERSION,
            str_replace(' ', '_', PHP_OS . ' ' . $uname('r')),
            $uname('m'),
        );
    }

    /** The version as Composer names it, or null when Composer does not know this package. */
    private static function installedVersion(): ?string
    {
        if (!class_exists(InstalledVersions::class)) {
            return null;
        }

        try {
            return InstalledVersions::getPrettyVersion(self::PACKAGE);
        } catch (\OutOfBoundsException) {
            return null;
        }
    }

    /**
     * Composer names the `v4.x` branch `v4.x-dev`. It is reported as `4.x-dev`,
     * so that every 4.x version starts with `4.`, as a tag such as `4.0.0` does.
     */
    private static function reportedVersion(?string $installed): string
    {
        if ($installed === null || $installed === '') {
            return self::UNKNOWN_VERSION;
        }

        $version = (string) preg_replace('/^v(?=\d)/', '', $installed);

        return (string) preg_replace('/[^A-Za-z0-9.+_\/-]/', '_', $version);
    }
}
