<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

class OtlpMetricStreamDestinationResponse extends JsonSerializableType
{
    /**
     * @var value-of<OtlpDestinationTypeEnum> $type
     */
    #[JsonProperty('type')]
    private string $type;

    /**
     * @var OtlpMetricStreamConfigResponse $configuration
     */
    #[JsonProperty('configuration')]
    private OtlpMetricStreamConfigResponse $configuration;

    /**
     * @param array{
     *   type: value-of<OtlpDestinationTypeEnum>,
     *   configuration: OtlpMetricStreamConfigResponse,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->configuration = $values['configuration'];
    }

    /**
     * @return value-of<OtlpDestinationTypeEnum>
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param value-of<OtlpDestinationTypeEnum> $value
     */
    public function setType(string $value): self
    {
        $this->type = $value;
        $this->_setField('type');
        return $this;
    }

    /**
     * @return OtlpMetricStreamConfigResponse
     */
    public function getConfiguration(): OtlpMetricStreamConfigResponse
    {
        return $this->configuration;
    }

    /**
     * @param OtlpMetricStreamConfigResponse $value
     */
    public function setConfiguration(OtlpMetricStreamConfigResponse $value): self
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
