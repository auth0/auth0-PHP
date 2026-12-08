<?php

namespace Auth0\SDK\API\Management\MetricStreams\Requests;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Types\MetricTypes;
use Auth0\SDK\API\Management\Core\Types\ArrayType;
use Auth0\SDK\API\Management\Types\MetricStreamStatusEnum;
use Auth0\SDK\API\Management\Types\DatadogMetricStreamDestination;
use Auth0\SDK\API\Management\Types\OtlpMetricStreamDestination;
use Auth0\SDK\API\Management\Types\CloudWatchMetricStreamDestination;
use Auth0\SDK\API\Management\Core\Types\Union;

class UpdateMetricStreamRequestContent extends JsonSerializableType
{
    /**
     * @var ?string $name Name of the metric stream.
     */
    #[JsonProperty('name')]
    private ?string $name;

    /**
     * @var ?array<MetricTypes> $subscriptions List of metric types subscribed to in this stream.
     */
    #[JsonProperty('subscriptions'), ArrayType([MetricTypes::class])]
    private ?array $subscriptions;

    /**
     * @var ?value-of<MetricStreamStatusEnum> $status
     */
    #[JsonProperty('status')]
    private ?string $status;

    /**
     * @var (
     *    DatadogMetricStreamDestination
     *   |OtlpMetricStreamDestination
     *   |CloudWatchMetricStreamDestination
     * )|null $destination
     */
    #[JsonProperty('destination'), Union(DatadogMetricStreamDestination::class, OtlpMetricStreamDestination::class, CloudWatchMetricStreamDestination::class, 'null')]
    private DatadogMetricStreamDestination|OtlpMetricStreamDestination|CloudWatchMetricStreamDestination|null $destination;

    /**
     * @param array{
     *   name?: ?string,
     *   subscriptions?: ?array<MetricTypes>,
     *   status?: ?value-of<MetricStreamStatusEnum>,
     *   destination?: (
     *    DatadogMetricStreamDestination
     *   |OtlpMetricStreamDestination
     *   |CloudWatchMetricStreamDestination
     * )|null,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->subscriptions = $values['subscriptions'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->destination = $values['destination'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param ?string $value
     */
    public function setName(?string $value = null): self
    {
        $this->name = $value;
        $this->_setField('name');
        return $this;
    }

    /**
     * @return ?array<MetricTypes>
     */
    public function getSubscriptions(): ?array
    {
        return $this->subscriptions;
    }

    /**
     * @param ?array<MetricTypes> $value
     */
    public function setSubscriptions(?array $value = null): self
    {
        $this->subscriptions = $value;
        $this->_setField('subscriptions');
        return $this;
    }

    /**
     * @return ?value-of<MetricStreamStatusEnum>
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param ?value-of<MetricStreamStatusEnum> $value
     */
    public function setStatus(?string $value = null): self
    {
        $this->status = $value;
        $this->_setField('status');
        return $this;
    }

    /**
     * @return (
     *    DatadogMetricStreamDestination
     *   |OtlpMetricStreamDestination
     *   |CloudWatchMetricStreamDestination
     * )|null
     */
    public function getDestination(): DatadogMetricStreamDestination|OtlpMetricStreamDestination|CloudWatchMetricStreamDestination|null
    {
        return $this->destination;
    }

    /**
     * @param (
     *    DatadogMetricStreamDestination
     *   |OtlpMetricStreamDestination
     *   |CloudWatchMetricStreamDestination
     * )|null $value
     */
    public function setDestination(DatadogMetricStreamDestination|OtlpMetricStreamDestination|CloudWatchMetricStreamDestination|null $value = null): self
    {
        $this->destination = $value;
        $this->_setField('destination');
        return $this;
    }
}
