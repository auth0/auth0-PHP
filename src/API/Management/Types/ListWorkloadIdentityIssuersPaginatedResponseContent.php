<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;

/**
 * Checkpoint paginated list of workload identity issuers, newest first.
 */
class ListWorkloadIdentityIssuersPaginatedResponseContent extends JsonSerializableType
{
    /**
     * @var ?string $next A cursor to be used as the "from" query parameter for the next page of results.
     */
    #[JsonProperty('next')]
    private ?string $next;

    /**
     * @var array<WorkloadIdentityIssuer> $workloadIdentityIssuers
     */
    #[JsonProperty('workload_identity_issuers'), ArrayType([WorkloadIdentityIssuer::class])]
    private array $workloadIdentityIssuers;

    /**
     * @param array{
     *   workloadIdentityIssuers: array<WorkloadIdentityIssuer>,
     *   next?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->next = $values['next'] ?? null;
        $this->workloadIdentityIssuers = $values['workloadIdentityIssuers'];
    }

    /**
     * @return ?string
     */
    public function getNext(): ?string
    {
        return $this->next;
    }

    /**
     * @param ?string $value
     */
    public function setNext(?string $value = null): self
    {
        $this->next = $value;
        $this->_setField('next');
        return $this;
    }

    /**
     * @return array<WorkloadIdentityIssuer>
     */
    public function getWorkloadIdentityIssuers(): array
    {
        return $this->workloadIdentityIssuers;
    }

    /**
     * @param array<WorkloadIdentityIssuer> $value
     */
    public function setWorkloadIdentityIssuers(array $value): self
    {
        $this->workloadIdentityIssuers = $value;
        $this->_setField('workloadIdentityIssuers');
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
