<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event payload.
 */
class EventStreamCloudEventRoleUpdatedData extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventRoleUpdatedObject $object
     */
    #[JsonProperty('object')]
    private EventStreamCloudEventRoleUpdatedObject $object;

    /**
     * @var ?EventStreamCloudEventRoleUpdatedPreviousObject $previousObject
     */
    #[JsonProperty('previous_object')]
    private ?EventStreamCloudEventRoleUpdatedPreviousObject $previousObject;

    /**
     * @var ?EventStreamCloudEventContext $context
     */
    #[JsonProperty('context')]
    private ?EventStreamCloudEventContext $context;

    /**
     * @param array{
     *   object: EventStreamCloudEventRoleUpdatedObject,
     *   previousObject?: ?EventStreamCloudEventRoleUpdatedPreviousObject,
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
     * @return EventStreamCloudEventRoleUpdatedObject
     */
    public function getObject(): EventStreamCloudEventRoleUpdatedObject
    {
        return $this->object;
    }

    /**
     * @param EventStreamCloudEventRoleUpdatedObject $value
     */
    public function setObject(EventStreamCloudEventRoleUpdatedObject $value): self
    {
        $this->object = $value;
        $this->_setField('object');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventRoleUpdatedPreviousObject
     */
    public function getPreviousObject(): ?EventStreamCloudEventRoleUpdatedPreviousObject
    {
        return $this->previousObject;
    }

    /**
     * @param ?EventStreamCloudEventRoleUpdatedPreviousObject $value
     */
    public function setPreviousObject(?EventStreamCloudEventRoleUpdatedPreviousObject $value = null): self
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
