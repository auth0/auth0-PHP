<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;

class CreateMetricStreamCloudWatchRequestContent extends JsonSerializableType
{
    /**
     * @var string $name Name of the metric stream.
     */
    #[JsonProperty('name')]
    private string $name;

    /**
     * @var array<MetricTypes> $subscriptions List of metric types subscribed to in this stream.
     */
    #[JsonProperty('subscriptions'), ArrayType([MetricTypes::class])]
    private array $subscriptions;

    /**
     * @var ?value-of<MetricStreamStatusEnum> $status
     */
    #[JsonProperty('status')]
    private ?string $status;

    /**
     * @var CloudWatchMetricStreamDestination $destination
     */
    #[JsonProperty('destination')]
    private CloudWatchMetricStreamDestination $destination;

    /**
     * @param array{
     *   name: string,
     *   subscriptions: array<MetricTypes>,
     *   destination: CloudWatchMetricStreamDestination,
     *   status?: ?value-of<MetricStreamStatusEnum>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->subscriptions = $values['subscriptions'];
        $this->status = $values['status'] ?? null;
        $this->destination = $values['destination'];
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $value
     */
    public function setName(string $value): self
    {
        $this->name = $value;
        $this->_setField('name');
        return $this;
    }

    /**
     * @return array<MetricTypes>
     */
    public function getSubscriptions(): array
    {
        return $this->subscriptions;
    }

    /**
     * @param array<MetricTypes> $value
     */
    public function setSubscriptions(array $value): self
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
     * @return CloudWatchMetricStreamDestination
     */
    public function getDestination(): CloudWatchMetricStreamDestination
    {
        return $this->destination;
    }

    /**
     * @param CloudWatchMetricStreamDestination $value
     */
    public function setDestination(CloudWatchMetricStreamDestination $value): self
    {
        $this->destination = $value;
        $this->_setField('destination');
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
