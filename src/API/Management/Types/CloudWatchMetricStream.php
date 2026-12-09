<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;
use DateTime;
use Auth0\SDK\API\Management\Core\Types\Date;

class CloudWatchMetricStream extends JsonSerializableType
{
    /**
     * @var ?string $id Unique identifier for the metric stream.
     */
    #[JsonProperty('id')]
    private ?string $id;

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
     * @var ?DateTime $createdAt Timestamp when the metric stream was created.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $createdAt;

    /**
     * @var ?DateTime $updatedAt Timestamp when the metric stream was last updated.
     */
    #[JsonProperty('updated_at'), Date(Date::TYPE_DATETIME)]
    private ?DateTime $updatedAt;

    /**
     * @var ?CloudWatchMetricStreamDestinationResponse $destination
     */
    #[JsonProperty('destination')]
    private ?CloudWatchMetricStreamDestinationResponse $destination;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   subscriptions?: ?array<MetricTypes>,
     *   status?: ?value-of<MetricStreamStatusEnum>,
     *   createdAt?: ?DateTime,
     *   updatedAt?: ?DateTime,
     *   destination?: ?CloudWatchMetricStreamDestinationResponse,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->subscriptions = $values['subscriptions'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->destination = $values['destination'] ?? null;
    }

    /**
     * @return ?string
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @param ?string $value
     */
    public function setId(?string $value = null): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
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
     * @return ?DateTime
     */
    public function getCreatedAt(): ?DateTime
    {
        return $this->createdAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setCreatedAt(?DateTime $value = null): self
    {
        $this->createdAt = $value;
        $this->_setField('createdAt');
        return $this;
    }

    /**
     * @return ?DateTime
     */
    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    /**
     * @param ?DateTime $value
     */
    public function setUpdatedAt(?DateTime $value = null): self
    {
        $this->updatedAt = $value;
        $this->_setField('updatedAt');
        return $this;
    }

    /**
     * @return ?CloudWatchMetricStreamDestinationResponse
     */
    public function getDestination(): ?CloudWatchMetricStreamDestinationResponse
    {
        return $this->destination;
    }

    /**
     * @param ?CloudWatchMetricStreamDestinationResponse $value
     */
    public function setDestination(?CloudWatchMetricStreamDestinationResponse $value = null): self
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
