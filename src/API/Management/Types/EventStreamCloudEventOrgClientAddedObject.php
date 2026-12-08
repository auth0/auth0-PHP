<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content.
 */
class EventStreamCloudEventOrgClientAddedObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientAddedObjectOrganization $organization
     */
    #[JsonProperty('organization')]
    private EventStreamCloudEventOrgClientAddedObjectOrganization $organization;

    /**
     * @var EventStreamCloudEventOrgClientAddedObjectClient $client
     */
    #[JsonProperty('client')]
    private EventStreamCloudEventOrgClientAddedObjectClient $client;

    /**
     * @var ?bool $useForMemberAccess When true, this client is used for member access to the organization.
     */
    #[JsonProperty('use_for_member_access')]
    private ?bool $useForMemberAccess;

    /**
     * @param array{
     *   organization: EventStreamCloudEventOrgClientAddedObjectOrganization,
     *   client: EventStreamCloudEventOrgClientAddedObjectClient,
     *   useForMemberAccess?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->organization = $values['organization'];
        $this->client = $values['client'];
        $this->useForMemberAccess = $values['useForMemberAccess'] ?? null;
    }

    /**
     * @return EventStreamCloudEventOrgClientAddedObjectOrganization
     */
    public function getOrganization(): EventStreamCloudEventOrgClientAddedObjectOrganization
    {
        return $this->organization;
    }

    /**
     * @param EventStreamCloudEventOrgClientAddedObjectOrganization $value
     */
    public function setOrganization(EventStreamCloudEventOrgClientAddedObjectOrganization $value): self
    {
        $this->organization = $value;
        $this->_setField('organization');
        return $this;
    }

    /**
     * @return EventStreamCloudEventOrgClientAddedObjectClient
     */
    public function getClient(): EventStreamCloudEventOrgClientAddedObjectClient
    {
        return $this->client;
    }

    /**
     * @param EventStreamCloudEventOrgClientAddedObjectClient $value
     */
    public function setClient(EventStreamCloudEventOrgClientAddedObjectClient $value): self
    {
        $this->client = $value;
        $this->_setField('client');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getUseForMemberAccess(): ?bool
    {
        return $this->useForMemberAccess;
    }

    /**
     * @param ?bool $value
     */
    public function setUseForMemberAccess(?bool $value = null): self
    {
        $this->useForMemberAccess = $value;
        $this->_setField('useForMemberAccess');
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
