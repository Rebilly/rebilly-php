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

use DateTimeImmutable;
use DateTimeInterface;
use JsonSerializable;
use Rebilly\Sdk\Trait\HasMetadata;

class PayoutRequestBatchOperation implements JsonSerializable
{
    use HasMetadata;

    public const TYPE_APPROVE = 'approve';

    public const TYPE_BLOCK = 'block';

    public const TYPE_UNBLOCK = 'unblock';

    public const TYPE_AUTO_ALLOCATE = 'auto-allocate';

    public const TYPE_PROCESS = 'process';

    public const TYPE_ADD = 'add';

    public const TYPE_REMOVE = 'remove';

    public const TYPE_MOVE = 'move';

    public const STATUS_COMPLETED = 'completed';

    private array $fields = [];

    public function __construct(array $data = [], array $metadata = [])
    {
        if (array_key_exists('id', $data)) {
            $this->setId($data['id']);
        }
        if (array_key_exists('type', $data)) {
            $this->setType($data['type']);
        }
        if (array_key_exists('batchId', $data)) {
            $this->setBatchId($data['batchId']);
        }
        if (array_key_exists('targetBatchId', $data)) {
            $this->setTargetBatchId($data['targetBatchId']);
        }
        if (array_key_exists('startedBy', $data)) {
            $this->setStartedBy($data['startedBy']);
        }
        if (array_key_exists('userId', $data)) {
            $this->setUserId($data['userId']);
        }
        if (array_key_exists('status', $data)) {
            $this->setStatus($data['status']);
        }
        if (array_key_exists('total', $data)) {
            $this->setTotal($data['total']);
        }
        if (array_key_exists('applied', $data)) {
            $this->setApplied($data['applied']);
        }
        if (array_key_exists('skipped', $data)) {
            $this->setSkipped($data['skipped']);
        }
        if (array_key_exists('unchanged', $data)) {
            $this->setUnchanged($data['unchanged']);
        }
        if (array_key_exists('createdTime', $data)) {
            $this->setCreatedTime($data['createdTime']);
        }
        if (array_key_exists('updatedTime', $data)) {
            $this->setUpdatedTime($data['updatedTime']);
        }
        if (array_key_exists('_links', $data)) {
            $this->setLinks($data['_links']);
        }
        $this->setMetadata($metadata);
    }

    public static function from(array $data = [], array $metadata = []): self
    {
        return new self($data, $metadata);
    }

    public function getId(): string
    {
        return $this->fields['id'];
    }

    public function getType(): string
    {
        return $this->fields['type'];
    }

    public function getBatchId(): string
    {
        return $this->fields['batchId'];
    }

    public function getTargetBatchId(): ?string
    {
        return $this->fields['targetBatchId'] ?? null;
    }

    public function getStartedBy(): string
    {
        return $this->fields['startedBy'];
    }

    public function getUserId(): ?string
    {
        return $this->fields['userId'] ?? null;
    }

    public function getStatus(): string
    {
        return $this->fields['status'];
    }

    public function getTotal(): int
    {
        return $this->fields['total'];
    }

    public function getApplied(): int
    {
        return $this->fields['applied'];
    }

    public function getSkipped(): int
    {
        return $this->fields['skipped'];
    }

    public function getUnchanged(): int
    {
        return $this->fields['unchanged'];
    }

    public function getCreatedTime(): ?DateTimeImmutable
    {
        return $this->fields['createdTime'] ?? null;
    }

    public function getUpdatedTime(): ?DateTimeImmutable
    {
        return $this->fields['updatedTime'] ?? null;
    }

    /**
     * @return null|ResourceLink[]
     */
    public function getLinks(): ?array
    {
        return $this->fields['_links'] ?? null;
    }

    public function jsonSerialize(): array
    {
        $data = [];
        if (array_key_exists('id', $this->fields)) {
            $data['id'] = $this->fields['id'];
        }
        if (array_key_exists('type', $this->fields)) {
            $data['type'] = $this->fields['type'];
        }
        if (array_key_exists('batchId', $this->fields)) {
            $data['batchId'] = $this->fields['batchId'];
        }
        if (array_key_exists('targetBatchId', $this->fields)) {
            $data['targetBatchId'] = $this->fields['targetBatchId'];
        }
        if (array_key_exists('startedBy', $this->fields)) {
            $data['startedBy'] = $this->fields['startedBy'];
        }
        if (array_key_exists('userId', $this->fields)) {
            $data['userId'] = $this->fields['userId'];
        }
        if (array_key_exists('status', $this->fields)) {
            $data['status'] = $this->fields['status'];
        }
        if (array_key_exists('total', $this->fields)) {
            $data['total'] = $this->fields['total'];
        }
        if (array_key_exists('applied', $this->fields)) {
            $data['applied'] = $this->fields['applied'];
        }
        if (array_key_exists('skipped', $this->fields)) {
            $data['skipped'] = $this->fields['skipped'];
        }
        if (array_key_exists('unchanged', $this->fields)) {
            $data['unchanged'] = $this->fields['unchanged'];
        }
        if (array_key_exists('createdTime', $this->fields)) {
            $data['createdTime'] = $this->fields['createdTime']?->format(DateTimeInterface::RFC3339);
        }
        if (array_key_exists('updatedTime', $this->fields)) {
            $data['updatedTime'] = $this->fields['updatedTime']?->format(DateTimeInterface::RFC3339);
        }
        if (array_key_exists('_links', $this->fields)) {
            $data['_links'] = $this->fields['_links'] !== null
                ? array_map(
                    static fn (ResourceLink $resourceLink) => $resourceLink->jsonSerialize(),
                    $this->fields['_links'],
                )
                : null;
        }

        return $data;
    }

    private function setId(string $id): static
    {
        $this->fields['id'] = $id;

        return $this;
    }

    private function setType(string $type): static
    {
        $this->fields['type'] = $type;

        return $this;
    }

    private function setBatchId(string $batchId): static
    {
        $this->fields['batchId'] = $batchId;

        return $this;
    }

    private function setTargetBatchId(null|string $targetBatchId): static
    {
        $this->fields['targetBatchId'] = $targetBatchId;

        return $this;
    }

    private function setStartedBy(string $startedBy): static
    {
        $this->fields['startedBy'] = $startedBy;

        return $this;
    }

    private function setUserId(null|string $userId): static
    {
        $this->fields['userId'] = $userId;

        return $this;
    }

    private function setStatus(string $status): static
    {
        $this->fields['status'] = $status;

        return $this;
    }

    private function setTotal(int $total): static
    {
        $this->fields['total'] = $total;

        return $this;
    }

    private function setApplied(int $applied): static
    {
        $this->fields['applied'] = $applied;

        return $this;
    }

    private function setSkipped(int $skipped): static
    {
        $this->fields['skipped'] = $skipped;

        return $this;
    }

    private function setUnchanged(int $unchanged): static
    {
        $this->fields['unchanged'] = $unchanged;

        return $this;
    }

    private function setCreatedTime(null|DateTimeImmutable|string $createdTime): static
    {
        if ($createdTime !== null && !($createdTime instanceof DateTimeImmutable)) {
            $createdTime = new DateTimeImmutable($createdTime);
        }

        $this->fields['createdTime'] = $createdTime;

        return $this;
    }

    private function setUpdatedTime(null|DateTimeImmutable|string $updatedTime): static
    {
        if ($updatedTime !== null && !($updatedTime instanceof DateTimeImmutable)) {
            $updatedTime = new DateTimeImmutable($updatedTime);
        }

        $this->fields['updatedTime'] = $updatedTime;

        return $this;
    }

    /**
     * @param null|array[]|ResourceLink[] $links
     */
    private function setLinks(null|array $links): static
    {
        $links = $links !== null ? array_map(
            fn ($value) => $value instanceof ResourceLink ? $value : ResourceLink::from($value),
            $links,
        ) : null;

        $this->fields['_links'] = $links;

        return $this;
    }
}
