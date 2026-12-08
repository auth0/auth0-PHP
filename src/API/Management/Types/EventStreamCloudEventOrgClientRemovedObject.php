<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content.
 */
class EventStreamCloudEventOrgClientRemovedObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientRemovedObjectOrganization $organization
     */
    #[JsonProperty('organization')]
    private EventStreamCloudEventOrgClientRemovedObjectOrganization $organization;

    /**
     * @var EventStreamCloudEventOrgClientRemovedObjectClient $client
     */
    #[JsonProperty('client')]
    private EventStreamCloudEventOrgClientRemovedObjectClient $client;

    /**
     * @param array{
     *   organization: EventStreamCloudEventOrgClientRemovedObjectOrganization,
     *   client: EventStreamCloudEventOrgClientRemovedObjectClient,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->organization = $values['organization'];
        $this->client = $values['client'];
    }

    /**
     * @return EventStreamCloudEventOrgClientRemovedObjectOrganization
     */
    public function getOrganization(): EventStreamCloudEventOrgClientRemovedObjectOrganization
    {
        return $this->organization;
    }

    /**
     * @param EventStreamCloudEventOrgClientRemovedObjectOrganization $value
     */
    public function setOrganization(EventStreamCloudEventOrgClientRemovedObjectOrganization $value): self
    {
        $this->organization = $value;
        $this->_setField('organization');
        return $this;
    }

    /**
     * @return EventStreamCloudEventOrgClientRemovedObjectClient
     */
    public function getClient(): EventStreamCloudEventOrgClientRemovedObjectClient
    {
        return $this->client;
    }

    /**
     * @param EventStreamCloudEventOrgClientRemovedObjectClient $value
     */
    public function setClient(EventStreamCloudEventOrgClientRemovedObjectClient $value): self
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
