<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content as it was prior to the change described by this event, when applicable.
 */
class EventStreamCloudEventOrgClientRemovedPreviousObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientRemovedPreviousObjectOrganization $organization
     */
    #[JsonProperty('organization')]
    private EventStreamCloudEventOrgClientRemovedPreviousObjectOrganization $organization;

    /**
     * @var EventStreamCloudEventOrgClientRemovedPreviousObjectClient $client
     */
    #[JsonProperty('client')]
    private EventStreamCloudEventOrgClientRemovedPreviousObjectClient $client;

    /**
     * @param array{
     *   organization: EventStreamCloudEventOrgClientRemovedPreviousObjectOrganization,
     *   client: EventStreamCloudEventOrgClientRemovedPreviousObjectClient,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->organization = $values['organization'];
        $this->client = $values['client'];
    }

    /**
     * @return EventStreamCloudEventOrgClientRemovedPreviousObjectOrganization
     */
    public function getOrganization(): EventStreamCloudEventOrgClientRemovedPreviousObjectOrganization
    {
        return $this->organization;
    }

    /**
     * @param EventStreamCloudEventOrgClientRemovedPreviousObjectOrganization $value
     */
    public function setOrganization(EventStreamCloudEventOrgClientRemovedPreviousObjectOrganization $value): self
    {
        $this->organization = $value;
        $this->_setField('organization');
        return $this;
    }

    /**
     * @return EventStreamCloudEventOrgClientRemovedPreviousObjectClient
     */
    public function getClient(): EventStreamCloudEventOrgClientRemovedPreviousObjectClient
    {
        return $this->client;
    }

    /**
     * @param EventStreamCloudEventOrgClientRemovedPreviousObjectClient $value
     */
    public function setClient(EventStreamCloudEventOrgClientRemovedPreviousObjectClient $value): self
    {
        $this->client = $value;
        $this->_setField('client');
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
