<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event payload.
 */
class EventStreamCloudEventRoleCreatedData extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventRoleCreatedObject $object
     */
    #[JsonProperty('object')]
    private EventStreamCloudEventRoleCreatedObject $object;

    /**
     * @var ?EventStreamCloudEventRoleCreatedPreviousObject $previousObject
     */
    #[JsonProperty('previous_object')]
    private ?EventStreamCloudEventRoleCreatedPreviousObject $previousObject;

    /**
     * @var ?EventStreamCloudEventContext $context
     */
    #[JsonProperty('context')]
    private ?EventStreamCloudEventContext $context;

    /**
     * @param array{
     *   object: EventStreamCloudEventRoleCreatedObject,
     *   previousObject?: ?EventStreamCloudEventRoleCreatedPreviousObject,
     *   context?: ?EventStreamCloudEventContext,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->object = $values['object'];
        $this->previousObject = $values['previousObject'] ?? null;
        $this->context = $values['context'] ?? null;
    }

    /**
     * @return EventStreamCloudEventRoleCreatedObject
     */
    public function getObject(): EventStreamCloudEventRoleCreatedObject
    {
        return $this->object;
    }

    /**
     * @param EventStreamCloudEventRoleCreatedObject $value
     */
    public function setObject(EventStreamCloudEventRoleCreatedObject $value): self
    {
        $this->object = $value;
        $this->_setField('object');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventRoleCreatedPreviousObject
     */
    public function getPreviousObject(): ?EventStreamCloudEventRoleCreatedPreviousObject
    {
        return $this->previousObject;
    }

    /**
     * @param ?EventStreamCloudEventRoleCreatedPreviousObject $value
     */
    public function setPreviousObject(?EventStreamCloudEventRoleCreatedPreviousObject $value = null): self
    {
        $this->previousObject = $value;
        $this->_setField('previousObject');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventContext
     */
    public function getContext(): ?EventStreamCloudEventContext
    {
        return $this->context;
    }

    /**
     * @param ?EventStreamCloudEventContext $value
     */
    public function setContext(?EventStreamCloudEventContext $value = null): self
    {
        $this->context = $value;
        $this->_setField('context');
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
