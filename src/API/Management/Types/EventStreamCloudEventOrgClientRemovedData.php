<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event payload.
 */
class EventStreamCloudEventOrgClientRemovedData extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientRemovedObject $object
     */
    #[JsonProperty('object')]
    private EventStreamCloudEventOrgClientRemovedObject $object;

    /**
     * @var ?EventStreamCloudEventOrgClientRemovedPreviousObject $previousObject
     */
    #[JsonProperty('previous_object')]
    private ?EventStreamCloudEventOrgClientRemovedPreviousObject $previousObject;

    /**
     * @var ?EventStreamCloudEventContext $context
     */
    #[JsonProperty('context')]
    private ?EventStreamCloudEventContext $context;

    /**
     * @param array{
     *   object: EventStreamCloudEventOrgClientRemovedObject,
     *   previousObject?: ?EventStreamCloudEventOrgClientRemovedPreviousObject,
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
     * @return EventStreamCloudEventOrgClientRemovedObject
     */
    public function getObject(): EventStreamCloudEventOrgClientRemovedObject
    {
        return $this->object;
    }

    /**
     * @param EventStreamCloudEventOrgClientRemovedObject $value
     */
    public function setObject(EventStreamCloudEventOrgClientRemovedObject $value): self
    {
        $this->object = $value;
        $this->_setField('object');
        return $this;
    }

    /**
     * @return ?EventStreamCloudEventOrgClientRemovedPreviousObject
     */
    public function getPreviousObject(): ?EventStreamCloudEventOrgClientRemovedPreviousObject
    {
        return $this->previousObject;
    }

    /**
     * @param ?EventStreamCloudEventOrgClientRemovedPreviousObject $value
     */
    public function setPreviousObject(?EventStreamCloudEventOrgClientRemovedPreviousObject $value = null): self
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
