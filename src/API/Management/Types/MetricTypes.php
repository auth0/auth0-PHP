<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Metric types
 */
class MetricTypes extends JsonSerializableType
{
    /**
     * @var value-of<MetricStreamMetricTypeEnum> $metricType
     */
    #[JsonProperty('metric_type')]
    private string $metricType;

    /**
     * @param array{
     *   metricType: value-of<MetricStreamMetricTypeEnum>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->metricType = $values['metricType'];
    }

    /**
     * @return value-of<MetricStreamMetricTypeEnum>
     */
    public function getMetricType(): string
    {
        return $this->metricType;
    }

    /**
     * @param value-of<MetricStreamMetricTypeEnum> $value
     */
    public function setMetricType(string $value): self
    {
        $this->metricType = $value;
        $this->_setField('metricType');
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
