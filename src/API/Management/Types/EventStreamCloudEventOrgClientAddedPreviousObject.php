<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content as it was prior to the change described by this event, when applicable.
 */
class EventStreamCloudEventOrgClientAddedPreviousObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientAddedPreviousObjectOrganization $organization
     */
    #[JsonProperty('organization')]
    private EventStreamCloudEventOrgClientAddedPreviousObjectOrganization $organization;

    /**
     * @var EventStreamCloudEventOrgClientAddedPreviousObjectClient $client
     */
    #[JsonProperty('client')]
    private EventStreamCloudEventOrgClientAddedPreviousObjectClient $client;

    /**
     * @var ?bool $useForMemberAccess When true, this client is used for member access to the organization.
     */
    #[JsonProperty('use_for_member_access')]
    private ?bool $useForMemberAccess;

    /**
     * @param array{
     *   organization: EventStreamCloudEventOrgClientAddedPreviousObjectOrganization,
     *   client: EventStreamCloudEventOrgClientAddedPreviousObjectClient,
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
     * @return EventStreamCloudEventOrgClientAddedPreviousObjectOrganization
     */
    public function getOrganization(): EventStreamCloudEventOrgClientAddedPreviousObjectOrganization
    {
        return $this->organization;
    }

    /**
     * @param EventStreamCloudEventOrgClientAddedPreviousObjectOrganization $value
     */
    public function setOrganization(EventStreamCloudEventOrgClientAddedPreviousObjectOrganization $value): self
    {
        $this->organization = $value;
        $this->_setField('organization');
        return $this;
    }

    /**
     * @return EventStreamCloudEventOrgClientAddedPreviousObjectClient
     */
    public function getClient(): EventStreamCloudEventOrgClientAddedPreviousObjectClient
    {
        return $this->client;
    }

    /**
     * @param EventStreamCloudEventOrgClientAddedPreviousObjectClient $value
     */
    public function setClient(EventStreamCloudEventOrgClientAddedPreviousObjectClient $value): self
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
