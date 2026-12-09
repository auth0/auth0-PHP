<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

class ClientCreateAuthenticationMethodWorkloadFederationRule extends JsonSerializableType
{
    /**
     * @var string $claim The claim this rule checks. Must be a claim the referenced issuer maps.
     */
    #[JsonProperty('claim')]
    private string $claim;

    /**
     * @var string $pattern The value the claim must match. An exact value, or a prefix ending in `*`.
     */
    #[JsonProperty('pattern')]
    private string $pattern;

    /**
     * @param array{
     *   claim: string,
     *   pattern: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->claim = $values['claim'];
        $this->pattern = $values['pattern'];
    }

    /**
     * @return string
     */
    public function getClaim(): string
    {
        return $this->claim;
    }

    /**
     * @param string $value
     */
    public function setClaim(string $value): self
    {
        $this->claim = $value;
        $this->_setField('claim');
        return $this;
    }

    /**
     * @return string
     */
    public function getPattern(): string
    {
        return $this->pattern;
    }

    /**
     * @param string $value
     */
    public function setPattern(string $value): self
    {
        $this->pattern = $value;
        $this->_setField('pattern');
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
