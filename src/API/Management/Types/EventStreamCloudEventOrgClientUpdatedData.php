<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event payload.
 */
class EventStreamCloudEventOrgClientUpdatedData extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientUpdatedObject $object
     */
    #[JsonProperty('object')]
    private EventStreamCloudEventOrgClientUpdatedObject $object;

    /**
     * @var ?EventStreamCloudEventOrgClientUpdatedPreviousObject $previousObject
     */
    #[JsonProperty('previous_object')]
    private ?EventStreamCloudEventOrgClientUpdatedPreviousObject $previousObject;

    /**
     * @var ?EventStreamCloudEventContext $context
     */
    #[JsonProperty('context')]
    private ?EventStreamCloudEventContext $context;

    /**
     * @param array{
     *   object: EventStreamCloudEventOrgClientUpdatedObject,
     *   previousObject?: ?EventStreamCloudEventOrgClientUpdatedPreviousObject,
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
     * @return EventStreamCloudEventOrgClientUpdatedObject
     */
    public function getObject(): EventStreamCloudEventOrgClientUpdatedObject
    {
        return $this->object;
    }

    /**
     * @param EventStreamCloudEventOrgClientUpdatedObject $value
     */
    public function setObject(EventStreamCloudEventOrgClientUpdatedObject $value): self
    {
        $this->object = $value;
        $this->_setField('object');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventOrgClientUpdatedPreviousObject
     */
    public function getPreviousObject(): ?EventStreamCloudEventOrgClientUpdatedPreviousObject
    {
        return $this->previousObject;
    }

    /**
     * @param ?EventStreamCloudEventOrgClientUpdatedPreviousObject $value
     */
    public function setPreviousObject(?EventStreamCloudEventOrgClientUpdatedPreviousObject $value = null): self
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
