<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;

/**
 * Defines the workload_federation client authentication method. If this property is defined, the client is enabled to use the Workload Federation authentication method. It can only be set when the client is created, and the authentication method cannot be changed afterwards. Its issuer_id and rules can be updated, provided that rules are not set without an issuer_id and all rule claims are mapped by the referenced issuer
 */
class ClientCreateAuthenticationMethodWorkloadFederation extends JsonSerializableType
{
    /**
     * @var ?string $issuerId The ID of the workload identity issuer this client trusts. Must reference an existing workload identity issuer in the tenant.
     */
    #[JsonProperty('issuer_id')]
    private ?string $issuerId;

    /**
     * @var ?array<ClientCreateAuthenticationMethodWorkloadFederationRule> $rules
     */
    #[JsonProperty('rules'), ArrayType([ClientCreateAuthenticationMethodWorkloadFederationRule::class])]
    private ?array $rules;

    /**
     * @param array{
     *   issuerId?: ?string,
     *   rules?: ?array<ClientCreateAuthenticationMethodWorkloadFederationRule>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->issuerId = $values['issuerId'] ?? null;
        $this->rules = $values['rules'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getIssuerId(): ?string
    {
        return $this->issuerId;
    }

    /**
     * @param ?string $value
     */
    public function setIssuerId(?string $value = null): self
    {
        $this->issuerId = $value;
        $this->_setField('issuerId');
        return $this;
    }

    /**
     * @return ?array<ClientCreateAuthenticationMethodWorkloadFederationRule>
     */
    public function getRules(): ?array
    {
        return $this->rules;
    }

    /**
     * @param ?array<ClientCreateAuthenticationMethodWorkloadFederationRule> $value
     */
    public function setRules(?array $value = null): self
    {
        $this->rules = $value;
        $this->_setField('rules');
        return $this;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
