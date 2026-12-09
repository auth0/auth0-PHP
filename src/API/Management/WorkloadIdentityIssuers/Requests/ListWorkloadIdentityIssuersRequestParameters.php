<?php

namespace Auth0\SDK\API\Management\WorkloadIdentityIssuers\Requests;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;

class ListWorkloadIdentityIssuersRequestParameters extends JsonSerializableType
{
    /**
     * @var ?string $from Optional Id from which to start selection.
     */
    private ?string $from;

    /**
     * @var ?int $take Number of results per page. Defaults to 50; values that are not a positive integer fall back to 50 and values above 100 are capped at 100.
     */
    private ?int $take = 50;

    /**
     * @param array{
     *   from?: ?string,
     *   take?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->from = $values['from'] ?? null;
        $this->take = $values['take'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }

    /**
     * @param ?string $value
     */
    public function setFrom(?string $value = null): self
    {
        $this->from = $value;
        $this->_setField('from');
        return $this;
    }

    /**
     * @return ?int
     */
    public function getTake(): ?int
    {
        return $this->take;
    }

    /**
     * @param ?int $value
     */
    public function setTake(?int $value = null): self
    {
        $this->take = $value;
        $this->_setField('take');
        return $this;
    }
}
