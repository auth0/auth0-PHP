<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

class DatadogMetricStreamDestination extends JsonSerializableType
{
    /**
     * @var value-of<DatadogDestinationTypeEnum> $type
     */
    #[JsonProperty('type')]
    private string $type;

    /**
     * @var DatadogMetricStreamConfiguration $configuration
     */
    #[JsonProperty('configuration')]
    private DatadogMetricStreamConfiguration $configuration;

    /**
     * @param array{
     *   type: value-of<DatadogDestinationTypeEnum>,
     *   configuration: DatadogMetricStreamConfiguration,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->configuration = $values['configuration'];
    }

    /**
     * @return value-of<DatadogDestinationTypeEnum>
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param value-of<DatadogDestinationTypeEnum> $value
     */
    public function setType(string $value): self
    {
        $this->type = $value;
        $this->_setField('type');
        return $this;
    }

    /**
     * @return DatadogMetricStreamConfiguration
     */
    public function getConfiguration(): DatadogMetricStreamConfiguration
    {
        return $this->configuration;
    }

    /**
     * @param DatadogMetricStreamConfiguration $value
     */
    public function setConfiguration(DatadogMetricStreamConfiguration $value): self
    {
        $this->configuration = $value;
        $this->_setField('configuration');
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
