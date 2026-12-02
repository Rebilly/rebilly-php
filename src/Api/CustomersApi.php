<?php

/**
 * This source file is proprietary and part of Rebilly.
 *
 * (c) Rebilly SRL
 *     Rebilly Ltd.
 *     Rebilly Inc.
 *
 * @see https://www.rebilly.com
 */

declare(strict_types=1);

namespace Rebilly\Sdk\Api;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Utils;
use Rebilly\Sdk\Collection;
use Rebilly\Sdk\Model\Attachment;
use Rebilly\Sdk\Model\Customer;
use Rebilly\Sdk\Model\CustomerCreditBalance;
use Rebilly\Sdk\Model\CustomerInformation;
use Rebilly\Sdk\Model\CustomerTimeline;
use Rebilly\Sdk\Model\LeadSource;
use Rebilly\Sdk\Paginator;

class CustomersApi
{
    public function __construct(protected ?ClientInterface $client)
    {
    }

    public function create(
        Customer $customer,
    ): Customer {
        $uri = '/customers';

        $request = new Request('POST', $uri, headers: [
            'Accept' => 'application/json',
        ], body: Utils::jsonEncode($customer));
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return Customer::from($data, ['headers' => $response->getHeaders()]);
    }

    public function createLeadSource(
        string $id,
        LeadSource $leadSource,
    ): LeadSource {
        $pathParams = [
            '{id}' => $id,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/lead-source');

        $request = new Request('PUT', $uri, headers: [
            'Accept' => 'application/json',
        ], body: Utils::jsonEncode($leadSource));
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return LeadSource::from($data, ['headers' => $response->getHeaders()]);
    }

    public function createTimelineComment(
        string $id,
        CustomerTimeline $customerTimeline,
    ): CustomerTimeline {
        $pathParams = [
            '{id}' => $id,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/timeline');

        $request = new Request('POST', $uri, headers: [
            'Accept' => 'application/json',
        ], body: Utils::jsonEncode($customerTimeline));
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return CustomerTimeline::from($data, ['headers' => $response->getHeaders()]);
    }

    public function deleteLeadSource(
        string $id,
    ): void {
        $pathParams = [
            '{id}' => $id,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/lead-source');

        $request = new Request('DELETE', $uri);
        $this->client->send($request);
    }

    public function deleteTimelineMessage(
        string $id,
        string $messageId,
    ): void {
        $pathParams = [
            '{id}' => $id,
            '{messageId}' => $messageId,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/timeline/{messageId}');

        $request = new Request('DELETE', $uri);
        $this->client->send($request);
    }

    public function generateComplianceScreeningReport(
        string $id,
    ): Attachment {
        $pathParams = [
            '{id}' => $id,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/compliance-screening-report');

        $request = new Request('POST', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return Attachment::from($data, ['headers' => $response->getHeaders()]);
    }

    public function get(
        string $id,
        ?string $expand = null,
        ?string $fields = null,
    ): Customer {
        $pathParams = [
            '{id}' => $id,
        ];

        $queryParams = [
            'expand' => $expand,
            'fields' => $fields,
        ];
        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}?') . http_build_query($queryParams);

        $request = new Request('GET', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return Customer::from($data, ['headers' => $response->getHeaders()]);
    }

    /**
     * @return Collection<Customer>
     */
    public function getAll(
        ?int $limit = null,
        ?int $offset = null,
        ?string $filter = null,
        ?string $q = null,
        ?string $expand = null,
        ?string $fields = null,
        ?array $sort = null,
        ?string $links = null,
    ): Collection {
        $queryParams = [
            'limit' => $limit,
            'offset' => $offset,
            'filter' => $filter,
            'q' => $q,
            'expand' => $expand,
            'fields' => $fields,
            'sort' => $sort ? implode(',', $sort) : null,
            'links' => $links,
        ];
        $uri = '/customers?' . http_build_query($queryParams);

        $request = new Request('GET', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return new Collection(
            array_map(fn (array $item): Customer => Customer::from($item, ['headers' => $response->getHeaders()]), $data),
            (int) $response->getHeaderLine(Collection::HEADER_LIMIT),
            (int) $response->getHeaderLine(Collection::HEADER_OFFSET),
            (int) $response->getHeaderLine(Collection::HEADER_TOTAL),
            [
                'headers' => $response->getHeaders(),
            ]
        );
    }

    /**
     * @return Paginator<Customer>
     */
    public function getAllPaginator(
        ?int $limit = null,
        ?int $offset = null,
        ?string $filter = null,
        ?string $q = null,
        ?string $expand = null,
        ?string $fields = null,
        ?array $sort = null,
        ?string $links = null,
    ): Paginator {
        $closure = fn (?int $limit, ?int $offset): Collection => $this->getAll(
            limit: $limit,
            offset: $offset,
            filter: $filter,
            q: $q,
            expand: $expand,
            fields: $fields,
            sort: $sort,
            links: $links,
        );

        return new Paginator(
            $limit !== null || $offset !== null ? $closure(limit: $limit, offset: $offset) : null,
            $closure,
        );
    }

    /**
     * @return Collection<CustomerTimeline>
     */
    public function getAllTimelineMessages(
        string $id,
        ?int $limit = null,
        ?int $offset = null,
        ?string $filter = null,
        ?array $sort = null,
        ?string $q = null,
    ): Collection {
        $pathParams = [
            '{id}' => $id,
        ];

        $queryParams = [
            'limit' => $limit,
            'offset' => $offset,
            'filter' => $filter,
            'sort' => $sort ? implode(',', $sort) : null,
            'q' => $q,
        ];
        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/timeline?') . http_build_query($queryParams);

        $request = new Request('GET', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return new Collection(
            array_map(fn (array $item): CustomerTimeline => CustomerTimeline::from($item, ['headers' => $response->getHeaders()]), $data),
            (int) $response->getHeaderLine(Collection::HEADER_LIMIT),
            (int) $response->getHeaderLine(Collection::HEADER_OFFSET),
            (int) $response->getHeaderLine(Collection::HEADER_TOTAL),
            [
                'headers' => $response->getHeaders(),
            ]
        );
    }

    /**
     * @return Paginator<CustomerTimeline>
     */
    public function getAllTimelineMessagesPaginator(
        string $id,
        ?int $limit = null,
        ?int $offset = null,
        ?string $filter = null,
        ?array $sort = null,
        ?string $q = null,
    ): Paginator {
        $closure = fn (?int $limit, ?int $offset): Collection => $this->getAllTimelineMessages(
            id: $id,
            limit: $limit,
            offset: $offset,
            filter: $filter,
            sort: $sort,
            q: $q,
        );

        return new Paginator(
            $limit !== null || $offset !== null ? $closure(limit: $limit, offset: $offset) : null,
            $closure,
        );
    }

    public function getCustomerCreditBalance(
        string $id,
    ): CustomerCreditBalance {
        $pathParams = [
            '{id}' => $id,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/credit-balance');

        $request = new Request('GET', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return CustomerCreditBalance::from($data, ['headers' => $response->getHeaders()]);
    }

    public function getCustomerLifetimeSummaryMetrics(
        string $customerId,
    ): CustomerInformation {
        $pathParams = [
            '{customerId}' => $customerId,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/experimental/customers/{customerId}/summary-metrics');

        $request = new Request('GET', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return CustomerInformation::from($data, ['headers' => $response->getHeaders()]);
    }

    public function getLeadSource(
        string $id,
    ): LeadSource {
        $pathParams = [
            '{id}' => $id,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/lead-source');

        $request = new Request('GET', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return LeadSource::from($data, ['headers' => $response->getHeaders()]);
    }

    public function getTimelineMessage(
        string $id,
        string $messageId,
    ): CustomerTimeline {
        $pathParams = [
            '{id}' => $id,
            '{messageId}' => $messageId,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}/timeline/{messageId}');

        $request = new Request('GET', $uri, headers: [
            'Accept' => 'application/json',
        ]);
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return CustomerTimeline::from($data, ['headers' => $response->getHeaders()]);
    }

    public function merge(
        string $id,
        string $targetCustomerId,
    ): void {
        $pathParams = [
            '{id}' => $id,
        ];

        $queryParams = [
            'targetCustomerId' => $targetCustomerId,
        ];
        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}?') . http_build_query($queryParams);

        $request = new Request('DELETE', $uri);
        $this->client->send($request);
    }

    public function update(
        string $id,
        Customer $customer,
    ): Customer {
        $pathParams = [
            '{id}' => $id,
        ];

        $uri = str_replace(array_keys($pathParams), array_values($pathParams), '/customers/{id}');

        $request = new Request('PUT', $uri, headers: [
            'Accept' => 'application/json',
        ], body: Utils::jsonEncode($customer));
        $response = $this->client->send($request);
        $data = Utils::jsonDecode((string) $response->getBody(), true);

        return Customer::from($data, ['headers' => $response->getHeaders()]);
    }
}
