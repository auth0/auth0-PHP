<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

class CloudWatchMetricStreamDestination extends JsonSerializableType
{
    /**
     * @var value-of<CloudWatchDestinationTypeEnum> $type
     */
    #[JsonProperty('type')]
    private string $type;

    /**
     * @var CloudWatchMetricStreamConfiguration $configuration
     */
    #[JsonProperty('configuration')]
    private CloudWatchMetricStreamConfiguration $configuration;

    /**
     * @param array{
     *   type: value-of<CloudWatchDestinationTypeEnum>,
     *   configuration: CloudWatchMetricStreamConfiguration,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->configuration = $values['configuration'];
    }

    /**
     * @return value-of<CloudWatchDestinationTypeEnum>
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param value-of<CloudWatchDestinationTypeEnum> $value
     */
    public function setType(string $value): self
    {
        $this->type = $value;
        $this->_setField('type');
        return $this;
    }

    /**
     * @return CloudWatchMetricStreamConfiguration
     */
    public function getConfiguration(): CloudWatchMetricStreamConfiguration
    {
        return $this->configuration;
    }

    /**
     * @param CloudWatchMetricStreamConfiguration $value
     */
    public function setConfiguration(CloudWatchMetricStreamConfiguration $value): self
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
