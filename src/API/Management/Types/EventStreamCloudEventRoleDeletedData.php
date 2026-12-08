<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event payload.
 */
class EventStreamCloudEventRoleDeletedData extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventRoleDeletedObject $object
     */
    #[JsonProperty('object')]
    private EventStreamCloudEventRoleDeletedObject $object;

    /**
     * @var ?EventStreamCloudEventRoleDeletedPreviousObject $previousObject
     */
    #[JsonProperty('previous_object')]
    private ?EventStreamCloudEventRoleDeletedPreviousObject $previousObject;

    /**
     * @var ?EventStreamCloudEventContext $context
     */
    #[JsonProperty('context')]
    private ?EventStreamCloudEventContext $context;

    /**
     * @param array{
     *   object: EventStreamCloudEventRoleDeletedObject,
     *   previousObject?: ?EventStreamCloudEventRoleDeletedPreviousObject,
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
     * @return EventStreamCloudEventRoleDeletedObject
     */
    public function getObject(): EventStreamCloudEventRoleDeletedObject
    {
        return $this->object;
    }

    /**
     * @param EventStreamCloudEventRoleDeletedObject $value
     */
    public function setObject(EventStreamCloudEventRoleDeletedObject $value): self
    {
        $this->object = $value;
        $this->_setField('object');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventRoleDeletedPreviousObject
     */
    public function getPreviousObject(): ?EventStreamCloudEventRoleDeletedPreviousObject
    {
        return $this->previousObject;
    }

    /**
     * @param ?EventStreamCloudEventRoleDeletedPreviousObject $value
     */
    public function setPreviousObject(?EventStreamCloudEventRoleDeletedPreviousObject $value = null): self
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
