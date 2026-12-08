<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;

class ListRolesOffsetPaginatedResponseContent extends JsonSerializableType
{
    /**
     * @var float $start
     */
    #[JsonProperty('start')]
    private float $start;

    /**
     * @var float $limit
     */
    #[JsonProperty('limit')]
    private float $limit;

    /**
     * @var float $total
     */
    #[JsonProperty('total')]
    private float $total;

    /**
     * @var ?bool $totalIsCapped True if counting stopped before reaching the true size of the result set, in which case `total` is a lower bound (the true size is `total` or greater). When false, `total` is the full count. This field may be omitted.
     */
    #[JsonProperty('total_is_capped')]
    private ?bool $totalIsCapped;

    /**
     * @var ?array<Role> $roles
     */
    #[JsonProperty('roles'), ArrayType([Role::class])]
    private ?array $roles;

    /**
     * @param array{
     *   start: float,
     *   limit: float,
     *   total: float,
     *   totalIsCapped?: ?bool,
     *   roles?: ?array<Role>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->start = $values['start'];
        $this->limit = $values['limit'];
        $this->total = $values['total'];
        $this->totalIsCapped = $values['totalIsCapped'] ?? null;
        $this->roles = $values['roles'] ?? null;
    }

    /**
     * @return float
     */
    public function getStart(): float
    {
        return $this->start;
    }

    /**
     * @param float $value
     */
    public function setStart(float $value): self
    {
        $this->start = $value;
        $this->_setField('start');
        return $this;
    }

    /**
     * @return float
     */
    public function getLimit(): float
    {
        return $this->limit;
    }

    /**
     * @param float $value
     */
    public function setLimit(float $value): self
    {
        $this->limit = $value;
        $this->_setField('limit');
        return $this;
    }

    /**
     * @return float
     */
    public function getTotal(): float
    {
        return $this->total;
    }

    /**
     * @param float $value
     */
    public function setTotal(float $value): self
    {
        $this->total = $value;
        $this->_setField('total');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getTotalIsCapped(): ?bool
    {
        return $this->totalIsCapped;
    }

    /**
     * @param ?bool $value
     */
    public function setTotalIsCapped(?bool $value = null): self
    {
        $this->totalIsCapped = $value;
        $this->_setField('totalIsCapped');
        return $this;
    }

    /**
     * @return ?array<Role>
     */
    public function getRoles(): ?array
    {
        return $this->roles;
    }

    /**
     * @param ?array<Role> $value
     */
    public function setRoles(?array $value = null): self
    {
        $this->roles = $value;
        $this->_setField('roles');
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
