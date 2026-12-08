<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Domain aliases settings for connections created from this profile.
 */
class ConnectionProfileDomainAliasesConfig extends JsonSerializableType
{
    /**
     * @var value-of<ConnectionProfileDomainAliasesConfigDomainVerificationEnum> $domainVerification
     */
    #[JsonProperty('domain_verification')]
    private string $domainVerification;

    /**
     * @param array{
     *   domainVerification: value-of<ConnectionProfileDomainAliasesConfigDomainVerificationEnum>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->domainVerification = $values['domainVerification'];
    }

    /**
     * @return value-of<ConnectionProfileDomainAliasesConfigDomainVerificationEnum>
     */
    public function getDomainVerification(): string
    {
        return $this->domainVerification;
    }

    /**
     * @param value-of<ConnectionProfileDomainAliasesConfigDomainVerificationEnum> $value
     */
    public function setDomainVerification(string $value): self
    {
        $this->domainVerification = $value;
        $this->_setField('domainVerification');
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
