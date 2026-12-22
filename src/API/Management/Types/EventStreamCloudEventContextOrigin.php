<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Origin describes the Auth0 or third-party service responsible for triggering
 * the entity change that produced this event.
 */
class EventStreamCloudEventContextOrigin extends JsonSerializableType
{
    /**
     * @var ?value-of<EventStreamCloudEventContextOriginTypeEnum> $type
     */
    #[JsonProperty('type')]
    private ?string $type;

    /**
     * @param array{
     *   type?: ?value-of<EventStreamCloudEventContextOriginTypeEnum>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return ?value-of<EventStreamCloudEventContextOriginTypeEnum>
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param ?value-of<EventStreamCloudEventContextOriginTypeEnum> $value
     */
    public function setType(?string $value = null): self
    {
        $this->type = $value;
        $this->_setField('type');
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
