<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;
use Auth0\SDK\API\Management\Core\Types\Union;

class ListMetricStreamsResponseContent extends JsonSerializableType
{
    /**
     * @var ?array<(
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )> $metricStreams
     */
    #[JsonProperty('metric_streams'), ArrayType([new Union(DatadogMetricStream::class, OtlpMetricStream::class, CloudWatchMetricStream::class)])]
    private ?array $metricStreams;

    /**
     * @var ?string $next Opaque identifier for use with the <i>from</i> query parameter for the next page of results.
     */
    #[JsonProperty('next')]
    private ?string $next;

    /**
     * @param array{
     *   metricStreams?: ?array<(
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )>,
     *   next?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->metricStreams = $values['metricStreams'] ?? null;
        $this->next = $values['next'] ?? null;
    }

    /**
     * @return ?array<(
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )>
     */
    public function getMetricStreams(): ?array
    {
        return $this->metricStreams;
    }

    /**
     * @param ?array<(
     *    DatadogMetricStream
     *   |OtlpMetricStream
     *   |CloudWatchMetricStream
     * )> $value
     */
    public function setMetricStreams(?array $value = null): self
    {
        $this->metricStreams = $value;
        $this->_setField('metricStreams');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getNext(): ?string
    {
        return $this->next;
    }

    /**
     * @param ?string $value
     */
    public function setNext(?string $value = null): self
    {
        $this->next = $value;
        $this->_setField('next');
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
