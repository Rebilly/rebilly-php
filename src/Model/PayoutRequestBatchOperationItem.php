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

namespace Rebilly\Sdk\Model;

use JsonSerializable;
use Rebilly\Sdk\Trait\HasMetadata;

class PayoutRequestBatchOperationItem implements JsonSerializable
{
    use HasMetadata;

    public const RESOURCE_TYPE_REQUEST = 'payout-request';

    public const RESOURCE_TYPE_REQUEST_ALLOCATION = 'payout-request-allocation';

    public const OUTCOME_SKIPPED = 'skipped';

    private array $fields = [];

    public function __construct(array $data = [], array $metadata = [])
    {
        if (array_key_exists('operationId', $data)) {
            $this->setOperationId($data['operationId']);
        }
        if (array_key_exists('resourceType', $data)) {
            $this->setResourceType($data['resourceType']);
        }
        if (array_key_exists('resourceId', $data)) {
            $this->setResourceId($data['resourceId']);
        }
        if (array_key_exists('outcome', $data)) {
            $this->setOutcome($data['outcome']);
        }
        if (array_key_exists('reason', $data)) {
            $this->setReason($data['reason']);
        }
        $this->setMetadata($metadata);
    }

    public static function from(array $data = [], array $metadata = []): self
    {
        return new self($data, $metadata);
    }

    public function getOperationId(): string
    {
        return $this->fields['operationId'];
    }

    public function getResourceType(): string
    {
        return $this->fields['resourceType'];
    }

    public function getResourceId(): string
    {
        return $this->fields['resourceId'];
    }

    public function getOutcome(): string
    {
        return $this->fields['outcome'];
    }

    public function getReason(): ?string
    {
        return $this->fields['reason'] ?? null;
    }

    public function jsonSerialize(): array
    {
        $data = [];
        if (array_key_exists('operationId', $this->fields)) {
            $data['operationId'] = $this->fields['operationId'];
        }
        if (array_key_exists('resourceType', $this->fields)) {
            $data['resourceType'] = $this->fields['resourceType'];
        }
        if (array_key_exists('resourceId', $this->fields)) {
            $data['resourceId'] = $this->fields['resourceId'];
        }
        if (array_key_exists('outcome', $this->fields)) {
            $data['outcome'] = $this->fields['outcome'];
        }
        if (array_key_exists('reason', $this->fields)) {
            $data['reason'] = $this->fields['reason'];
        }

        return $data;
    }

    private function setOperationId(string $operationId): static
    {
        $this->fields['operationId'] = $operationId;

        return $this;
    }

    private function setResourceType(string $resourceType): static
    {
        $this->fields['resourceType'] = $resourceType;

        return $this;
    }

    private function setResourceId(string $resourceId): static
    {
        $this->fields['resourceId'] = $resourceId;

        return $this;
    }

    private function setOutcome(string $outcome): static
    {
        $this->fields['outcome'] = $outcome;

        return $this;
    }

    private function setReason(null|string $reason): static
    {
        $this->fields['reason'] = $reason;

        return $this;
    }
}
