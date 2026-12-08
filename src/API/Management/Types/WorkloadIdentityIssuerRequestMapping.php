<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * A claim mapping in a request body. Unknown properties are ignored.
 */
class WorkloadIdentityIssuerRequestMapping extends JsonSerializableType
{
    /**
     * @var string $sourceClaim The name of the claim in the token that the workload presents.
     */
    #[JsonProperty('source_claim')]
    private string $sourceClaim;

    /**
     * @var string $targetClaim The name the claim takes in Auth0. The rules of a client refer to this name.
     */
    #[JsonProperty('target_claim')]
    private string $targetClaim;

    /**
     * @param array{
     *   sourceClaim: string,
     *   targetClaim: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->sourceClaim = $values['sourceClaim'];
        $this->targetClaim = $values['targetClaim'];
    }

    /**
     * @return string
     */
    public function getSourceClaim(): string
    {
        return $this->sourceClaim;
    }

    /**
     * @param string $value
     */
    public function setSourceClaim(string $value): self
    {
        $this->sourceClaim = $value;
        $this->_setField('sourceClaim');
        return $this;
    }

    /**
     * @return string
     */
    public function getTargetClaim(): string
    {
        return $this->targetClaim;
    }

    /**
     * @param string $value
     */
    public function setTargetClaim(string $value): self
    {
        $this->targetClaim = $value;
        $this->_setField('targetClaim');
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
