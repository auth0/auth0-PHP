<?php

namespace Auth0\SDK\API\Management\WorkloadIdentityIssuers\Requests;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Types\WorkloadIdentityIssuerRequestMapping;
use Auth0\SDK\API\Management\Core\Types\ArrayType;

class UpdateWorkloadIdentityIssuerRequestContent extends JsonSerializableType
{
    /**
     * @var ?string $displayName
     */
    #[JsonProperty('display_name')]
    private ?string $displayName;

    /**
     * @var ?string $issuer
     */
    #[JsonProperty('issuer')]
    private ?string $issuer;

    /**
     * @var ?string $jwksUri
     */
    #[JsonProperty('jwks_uri')]
    private ?string $jwksUri;

    /**
     * @var ?array<WorkloadIdentityIssuerRequestMapping> $mappings
     */
    #[JsonProperty('mappings'), ArrayType([WorkloadIdentityIssuerRequestMapping::class])]
    private ?array $mappings;

    /**
     * @param array{
     *   displayName?: ?string,
     *   issuer?: ?string,
     *   jwksUri?: ?string,
     *   mappings?: ?array<WorkloadIdentityIssuerRequestMapping>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->displayName = $values['displayName'] ?? null;
        $this->issuer = $values['issuer'] ?? null;
        $this->jwksUri = $values['jwksUri'] ?? null;
        $this->mappings = $values['mappings'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    /**
     * @param ?string $value
     */
    public function setDisplayName(?string $value = null): self
    {
        $this->displayName = $value;
        $this->_setField('displayName');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getIssuer(): ?string
    {
        return $this->issuer;
    }

    /**
     * @param ?string $value
     */
    public function setIssuer(?string $value = null): self
    {
        $this->issuer = $value;
        $this->_setField('issuer');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getJwksUri(): ?string
    {
        return $this->jwksUri;
    }

    /**
     * @param ?string $value
     */
    public function setJwksUri(?string $value = null): self
    {
        $this->jwksUri = $value;
        $this->_setField('jwksUri');
        return $this;
    }

    /**
     * @return ?array<WorkloadIdentityIssuerRequestMapping>
     */
    public function getMappings(): ?array
    {
        return $this->mappings;
    }

    /**
     * @param ?array<WorkloadIdentityIssuerRequestMapping> $value
     */
    public function setMappings(?array $value = null): self
    {
        $this->mappings = $value;
        $this->_setField('mappings');
        return $this;
    }
}
