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

class PayPalSettings implements JsonSerializable
{
    use HasMetadata;

    private array $fields = [];

    public function __construct(array $data = [], array $metadata = [])
    {
        if (array_key_exists('redirectUrl', $data)) {
            $this->setRedirectUrl($data['redirectUrl']);
        }
        if (array_key_exists('enableGuestCheckout', $data)) {
            $this->setEnableGuestCheckout($data['enableGuestCheckout']);
        }
        if (array_key_exists('useHostedCheckoutForm', $data)) {
            $this->setUseHostedCheckoutForm($data['useHostedCheckoutForm']);
        }
        if (array_key_exists('forceGuestCheckout', $data)) {
            $this->setForceGuestCheckout($data['forceGuestCheckout']);
        }
        if (array_key_exists('enableAlternativePaymentMethods', $data)) {
            $this->setEnableAlternativePaymentMethods($data['enableAlternativePaymentMethods']);
        }
        if (array_key_exists('useOrdersApi', $data)) {
            $this->setUseOrdersApi($data['useOrdersApi']);
        }
        $this->setMetadata($metadata);
    }

    public static function from(array $data = [], array $metadata = []): self
    {
        return new self($data, $metadata);
    }

    public function getRedirectUrl(): string
    {
        return $this->fields['redirectUrl'];
    }

    public function setRedirectUrl(string $redirectUrl): static
    {
        $this->fields['redirectUrl'] = $redirectUrl;

        return $this;
    }

    public function getEnableGuestCheckout(): ?bool
    {
        return $this->fields['enableGuestCheckout'] ?? null;
    }

    public function setEnableGuestCheckout(null|bool $enableGuestCheckout): static
    {
        $this->fields['enableGuestCheckout'] = $enableGuestCheckout;

        return $this;
    }

    public function getUseHostedCheckoutForm(): ?bool
    {
        return $this->fields['useHostedCheckoutForm'] ?? null;
    }

    public function setUseHostedCheckoutForm(null|bool $useHostedCheckoutForm): static
    {
        $this->fields['useHostedCheckoutForm'] = $useHostedCheckoutForm;

        return $this;
    }

    public function getForceGuestCheckout(): ?bool
    {
        return $this->fields['forceGuestCheckout'] ?? null;
    }

    public function setForceGuestCheckout(null|bool $forceGuestCheckout): static
    {
        $this->fields['forceGuestCheckout'] = $forceGuestCheckout;

        return $this;
    }

    public function getEnableAlternativePaymentMethods(): ?bool
    {
        return $this->fields['enableAlternativePaymentMethods'] ?? null;
    }

    public function setEnableAlternativePaymentMethods(null|bool $enableAlternativePaymentMethods): static
    {
        $this->fields['enableAlternativePaymentMethods'] = $enableAlternativePaymentMethods;

        return $this;
    }

    public function getUseOrdersApi(): ?bool
    {
        return $this->fields['useOrdersApi'] ?? null;
    }

    public function setUseOrdersApi(null|bool $useOrdersApi): static
    {
        $this->fields['useOrdersApi'] = $useOrdersApi;

        return $this;
    }

    public function jsonSerialize(): array
    {
        $data = [];
        if (array_key_exists('redirectUrl', $this->fields)) {
            $data['redirectUrl'] = $this->fields['redirectUrl'];
        }
        if (array_key_exists('enableGuestCheckout', $this->fields)) {
            $data['enableGuestCheckout'] = $this->fields['enableGuestCheckout'];
        }
        if (array_key_exists('useHostedCheckoutForm', $this->fields)) {
            $data['useHostedCheckoutForm'] = $this->fields['useHostedCheckoutForm'];
        }
        if (array_key_exists('forceGuestCheckout', $this->fields)) {
            $data['forceGuestCheckout'] = $this->fields['forceGuestCheckout'];
        }
        if (array_key_exists('enableAlternativePaymentMethods', $this->fields)) {
            $data['enableAlternativePaymentMethods'] = $this->fields['enableAlternativePaymentMethods'];
        }
        if (array_key_exists('useOrdersApi', $this->fields)) {
            $data['useOrdersApi'] = $this->fields['useOrdersApi'];
        }

        return $data;
    }
}
