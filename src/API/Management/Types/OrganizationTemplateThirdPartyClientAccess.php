<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;

/**
 * Controls whether third-party clients can access organizations using this template.
 */
class OrganizationTemplateThirdPartyClientAccess extends JsonSerializableType
{
    /**
     * @var value-of<OrganizationTemplateThirdPartyClientAccessDefaultValueEnum> $defaultValue
     */
    #[JsonProperty('default_value')]
    private string $defaultValue;

    /**
     * @var array<value-of<OrganizationTemplateThirdPartyClientAccessEnum>> $allowedValues The allowed third-party client access values.
     */
    #[JsonProperty('allowed_values'), ArrayType(['string'])]
    private array $allowedValues;

    /**
     * @param array{
     *   defaultValue: value-of<OrganizationTemplateThirdPartyClientAccessDefaultValueEnum>,
     *   allowedValues: array<value-of<OrganizationTemplateThirdPartyClientAccessEnum>>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->defaultValue = $values['defaultValue'];
        $this->allowedValues = $values['allowedValues'];
    }

    /**
     * @return value-of<OrganizationTemplateThirdPartyClientAccessDefaultValueEnum>
     */
    public function getDefaultValue(): string
    {
        return $this->defaultValue;
    }

    /**
     * @param value-of<OrganizationTemplateThirdPartyClientAccessDefaultValueEnum> $value
     */
    public function setDefaultValue(string $value): self
    {
        $this->defaultValue = $value;
        $this->_setField('defaultValue');
        return $this;
    }

    /**
     * @return array<value-of<OrganizationTemplateThirdPartyClientAccessEnum>>
     */
    public function getAllowedValues(): array
    {
        return $this->allowedValues;
    }

    /**
     * @param array<value-of<OrganizationTemplateThirdPartyClientAccessEnum>> $value
     */
    public function setAllowedValues(array $value): self
    {
        $this->allowedValues = $value;
        $this->_setField('allowedValues');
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
