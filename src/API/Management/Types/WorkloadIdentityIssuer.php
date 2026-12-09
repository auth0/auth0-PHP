<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;
use DateTime;
use Auth0\SDK\API\Management\Core\Types\Date;

class WorkloadIdentityIssuer extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    private ?string $id;

    /**
     * @var ?string $displayName
     */
    #[JsonProperty('display_name')]
    private ?string $displayName;

    /**
     * @var string $issuer
     */
    #[JsonProperty('issuer')]
    private string $issuer;

    /**
     * @var string $jwksUri
     */
    #[JsonProperty('jwks_uri')]
    private string $jwksUri;

    /**
     * @var array<WorkloadIdentityIssuerMapping> $mappings
     */
    #[JsonProperty('mappings'), ArrayType([WorkloadIdentityIssuerMapping::class])]
    private array $mappings;

    /**
     * @var ?DateTime $createdAt Timestamp of creation.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $createdAt;

    /**
     * @var ?DateTime $updatedAt Timestamp of last update.
     */
    #[JsonProperty('updated_at'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $updatedAt;

    /**
     * @param array{
     *   issuer: string,
     *   jwksUri: string,
     *   mappings: array<WorkloadIdentityIssuerMapping>,
     *   id?: ?string,
     *   displayName?: ?string,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'] ?? null;
        $this->displayName = $values['displayName'] ?? null;
        $this->issuer = $values['issuer'];
        $this->jwksUri = $values['jwksUri'];
        $this->mappings = $values['mappings'];
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param ?string $value
     */
    public function setId(?string $value = null): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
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
     * @return string
     */
    public function getIssuer(): string
    {
        return $this->issuer;
    }

    /**
     * @param string $value
     */
    public function setIssuer(string $value): self
    {
        $this->issuer = $value;
        $this->_setField('issuer');
        return $this;
    }

    /**
     * @return string
     */
    public function getJwksUri(): string
    {
        return $this->jwksUri;
    }

    /**
     * @param string $value
     */
    public function setJwksUri(string $value): self
    {
        $this->jwksUri = $value;
        $this->_setField('jwksUri');
        return $this;
    }

    /**
     * @return array<WorkloadIdentityIssuerMapping>
     */
    public function getMappings(): array
    {
        return $this->mappings;
    }

    /**
     * @param array<WorkloadIdentityIssuerMapping> $value
     */
    public function setMappings(array $value): self
    {
        $this->mappings = $value;
        $this->_setField('mappings');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setCreatedAt(?DateTime $value = null): self
    {
        $this->createdAt = $value;
        $this->_setField('createdAt');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setUpdatedAt(?DateTime $value = null): self
    {
        $this->updatedAt = $value;
        $this->_setField('updatedAt');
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
