<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event payload.
 */
class EventStreamCloudEventUserRoleAssignedData extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventUserRoleAssignedObject $object
     */
    #[JsonProperty('object')]
    private EventStreamCloudEventUserRoleAssignedObject $object;

    /**
     * @var ?EventStreamCloudEventUserRoleAssignedPreviousObject $previousObject
     */
    #[JsonProperty('previous_object')]
    private ?EventStreamCloudEventUserRoleAssignedPreviousObject $previousObject;

    /**
     * @var ?EventStreamCloudEventContext $context
     */
    #[JsonProperty('context')]
    private ?EventStreamCloudEventContext $context;

    /**
     * @param array{
     *   object: EventStreamCloudEventUserRoleAssignedObject,
     *   previousObject?: ?EventStreamCloudEventUserRoleAssignedPreviousObject,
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
     * @return EventStreamCloudEventUserRoleAssignedObject
     */
    public function getObject(): EventStreamCloudEventUserRoleAssignedObject
    {
        return $this->object;
    }

    /**
     * @param EventStreamCloudEventUserRoleAssignedObject $value
     */
    public function setObject(EventStreamCloudEventUserRoleAssignedObject $value): self
    {
        $this->object = $value;
        $this->_setField('object');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventUserRoleAssignedPreviousObject
     */
    public function getPreviousObject(): ?EventStreamCloudEventUserRoleAssignedPreviousObject
    {
        return $this->previousObject;
    }

    /**
     * @param ?EventStreamCloudEventUserRoleAssignedPreviousObject $value
     */
    public function setPreviousObject(?EventStreamCloudEventUserRoleAssignedPreviousObject $value = null): self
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
