<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

class CloudWatchMetricStreamDestinationResponse extends JsonSerializableType
{
    /**
     * @var value-of<CloudWatchDestinationTypeEnum> $type
     */
    #[JsonProperty('type')]
    private string $type;

    /**
     * @var CloudWatchMetricStreamConfigResponse $configuration
     */
    #[JsonProperty('configuration')]
    private CloudWatchMetricStreamConfigResponse $configuration;

    /**
     * @param array{
     *   type: value-of<CloudWatchDestinationTypeEnum>,
     *   configuration: CloudWatchMetricStreamConfigResponse,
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
     * @return CloudWatchMetricStreamConfigResponse
     */
    public function getConfiguration(): CloudWatchMetricStreamConfigResponse
    {
        return $this->configuration;
    }

    /**
     * @param CloudWatchMetricStreamConfigResponse $value
     */
    public function setConfiguration(CloudWatchMetricStreamConfigResponse $value): self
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
