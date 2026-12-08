<h1 align="center">Rebilly SDK for PHP</h1>

<p align="center">
  A typed PHP client for the <a href="https://www.rebilly.com/catalog/all">Rebilly REST APIs</a>,
  generated from the <a href="https://github.com/Rebilly/api-definitions">Rebilly API definitions</a>.
</p>

<p align="center">
  <a href="https://github.com/Rebilly/rebilly-php/actions/workflows/ci.yaml?query=branch%3Av4.x"><img src="https://github.com/Rebilly/rebilly-php/actions/workflows/ci.yaml/badge.svg?branch=v4.x" alt="CI status"></a>
  <a href="https://packagist.org/packages/rebilly/client-php#4.x-dev"><img src="https://img.shields.io/badge/packagist-4.x--dev-f28d1a" alt="Packagist version 4.x-dev"></a>
  <img src="https://img.shields.io/badge/php-8.1%2B-777bb4" alt="PHP 8.1 or later">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-MIT-brightgreen" alt="MIT license"></a>
</p>

> [!WARNING]
> **4.x is a development preview.** It has no stable release, and method names and types can change with any update.
> For production, use [3.x](https://github.com/Rebilly/rebilly-php/tree/main).

## Quick start

Install the SDK. It needs PHP 8.1 or later with the `curl` and `json` extensions, and has no Composer dependencies.

```bash
composer require rebilly/client-php:4.x-dev
```

Create a client and call the API.

```php
use RebillyApi\ClientFactory;
use RebillyApi\ContactObject;
use RebillyApi\Customer;

$client = ClientFactory::create(
    organizationId: '{organizationId}',
    secretKey: '{secretKey}',
    sandbox: true, // omit to call the live environment
);

$customer = $client->postCustomer(new Customer(
    websiteId: '{websiteId}',
    primaryAddress: new ContactObject(firstName: 'John', lastName: 'Doe'),
));

echo $client->getCustomer($customer->id)->primaryAddress?->firstName; // John
```

To find the values in braces, see [Obtain your organization ID and website ID][link-ids] and [Obtain a secret key][link-secret-key].

`4.x-dev` follows the [`v4.x` branch][link-github-4x]. Your `composer.lock` pins the commit that you installed.

## Usage

### Operations

Every API operation is one method of `Client`, named after its operation ID in the [API reference][link-api-doc]: the `GetCustomer` operation is `getCustomer()`.
Path parameters come first, then the request body, then the optional query parameters as named arguments.

```php
$customer = $client->getCustomer('{customerId}', expand: 'website');
```

Requests and responses are typed classes with public, nullable properties.
A property that you do not set is not sent, and a property that the API does not return is `null`.

### Lists

A collection operation returns an array of typed objects. Page through it with `limit` and `offset`.
To read the pagination headers, call the `WithHeaders` variant of the operation.

```php
$customers = $client->getCustomerCollection(limit: 20, offset: 40);

$page = $client->getCustomerCollectionWithHeaders(limit: 20);
$page->data;                       // Customer[]
$page->headers['paginationTotal']; // the size of the whole collection
```

### Errors

A response with status 400 or higher throws `ApiError`. A timeout throws `TimeoutError`, and any other failure to reach the API throws `RuntimeException`.

```php
use RebillyApi\ApiError;

try {
    $client->postCustomer(new Customer());
} catch (ApiError $error) {
    $error->status; // for example, 422
    $error->body;   // the decoded response body
}
```

### Timeouts and retries

By default, a request has no timeout and is sent up to 3 times.
The client retries after a failure to reach the API or a 408, 429, 500, 502, 503, or 504 response.
It retries only `GET`, `HEAD`, `PUT`, `DELETE`, and `OPTIONS` requests, and requests that you send with an idempotency key.

```php
$client = ClientFactory::create(
    organizationId: '{organizationId}',
    secretKey: '{secretKey}',
    timeout: 10.0,            // seconds
    retry: ['attempts' => 1], // send each request once
);

$client->postCustomer($customer, idempotencyKey: '{uniqueKey}');
```

## Differences from 3.x

4.x is a new client, not an update of 3.x. Code written for 3.x must be rewritten to use it.

| | 3.x | 4.x |
|---|---|---|
| Namespace | `Rebilly\Sdk` | `RebillyApi` |
| Dependencies | Guzzle | None |
| PHP | 8.0 or later | 8.1 or later |
| Creating a client | `new Client(['organizationId' => $id, 'apiKey' => $key])` | `ClientFactory::create($id, $key)` |
| Calling an operation | `$client->customers()->get($id)` | `$client->getCustomer($id)` |
| Building a model | `Customer::from([])->setWebsiteId($id)` | `new Customer(websiteId: $id)` |
| Reading a model | `$customer->getWebsiteId()` | `$customer->websiteId` |
| Validation errors | `DataValidationException` | `ApiError` with `$error->status === 422` |
| Collection totals | `Collection::getTotalItems()` | `...WithHeaders()->headers['paginationTotal']` |

## Versions

| Version | Status | Branch |
|---|---|---|
| 4.x | Development preview | [`v4.x`][link-github-4x] |
| 3.x | Current stable version | [`main`][link-github-3x] |
| 2.x | Unsupported | [`v2.x`][link-github-2x] |

## Contributing

`src/client.php` is generated: an automated pull request replaces the whole file when the API definitions change, so do not edit it here.
`src/ClientFactory.php` is written by hand.

[link-api-doc]: https://www.rebilly.com/catalog/all
[link-github-2x]: https://github.com/Rebilly/rebilly-php/tree/v2.x
[link-github-3x]: https://github.com/Rebilly/rebilly-php/tree/main
[link-github-4x]: https://github.com/Rebilly/rebilly-php/tree/v4.x
[link-ids]: https://www.rebilly.com/docs/settings/organizations-and-websites/#obtain-your-organization-id-and-website-id
[link-secret-key]: https://www.rebilly.com/docs/dev-docs/api-keys/#obtain-a-secret-key
