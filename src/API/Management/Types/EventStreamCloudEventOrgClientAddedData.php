<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event payload.
 */
class EventStreamCloudEventOrgClientAddedData extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientAddedObject $object
     */
    #[JsonProperty('object')]
    private EventStreamCloudEventOrgClientAddedObject $object;

    /**
     * @var ?EventStreamCloudEventOrgClientAddedPreviousObject $previousObject
     */
    #[JsonProperty('previous_object')]
    private ?EventStreamCloudEventOrgClientAddedPreviousObject $previousObject;

    /**
     * @var ?EventStreamCloudEventContext $context
     */
    #[JsonProperty('context')]
    private ?EventStreamCloudEventContext $context;

    /**
     * @param array{
     *   object: EventStreamCloudEventOrgClientAddedObject,
     *   previousObject?: ?EventStreamCloudEventOrgClientAddedPreviousObject,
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
     * @return EventStreamCloudEventOrgClientAddedObject
     */
    public function getObject(): EventStreamCloudEventOrgClientAddedObject
    {
        return $this->object;
    }

    /**
     * @param EventStreamCloudEventOrgClientAddedObject $value
     */
    public function setObject(EventStreamCloudEventOrgClientAddedObject $value): self
    {
        $this->object = $value;
        $this->_setField('object');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventOrgClientAddedPreviousObject
     */
    public function getPreviousObject(): ?EventStreamCloudEventOrgClientAddedPreviousObject
    {
        return $this->previousObject;
    }

    /**
     * @param ?EventStreamCloudEventOrgClientAddedPreviousObject $value
     */
    public function setPreviousObject(?EventStreamCloudEventOrgClientAddedPreviousObject $value = null): self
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
