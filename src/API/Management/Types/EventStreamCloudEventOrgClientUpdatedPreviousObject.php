<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content as it was prior to the change described by this event, when applicable.
 */
class EventStreamCloudEventOrgClientUpdatedPreviousObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientUpdatedPreviousObjectOrganization $organization
     */
    #[JsonProperty('organization')]
    private EventStreamCloudEventOrgClientUpdatedPreviousObjectOrganization $organization;

    /**
     * @var EventStreamCloudEventOrgClientUpdatedPreviousObjectClient $client
     */
    #[JsonProperty('client')]
    private EventStreamCloudEventOrgClientUpdatedPreviousObjectClient $client;

    /**
     * @var ?bool $useForMemberAccess When true, this client is used for member access to the organization.
     */
    #[JsonProperty('use_for_member_access')]
    private ?bool $useForMemberAccess;

    /**
     * @param array{
     *   organization: EventStreamCloudEventOrgClientUpdatedPreviousObjectOrganization,
     *   client: EventStreamCloudEventOrgClientUpdatedPreviousObjectClient,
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
     * @return EventStreamCloudEventOrgClientUpdatedPreviousObjectOrganization
     */
    public function getOrganization(): EventStreamCloudEventOrgClientUpdatedPreviousObjectOrganization
    {
        return $this->organization;
    }

    /**
     * @param EventStreamCloudEventOrgClientUpdatedPreviousObjectOrganization $value
     */
    public function setOrganization(EventStreamCloudEventOrgClientUpdatedPreviousObjectOrganization $value): self
    {
        $this->organization = $value;
        $this->_setField('organization');
        return $this;
    }

    /**
     * @return EventStreamCloudEventOrgClientUpdatedPreviousObjectClient
     */
    public function getClient(): EventStreamCloudEventOrgClientUpdatedPreviousObjectClient
    {
        return $this->client;
    }

    /**
     * @param EventStreamCloudEventOrgClientUpdatedPreviousObjectClient $value
     */
    public function setClient(EventStreamCloudEventOrgClientUpdatedPreviousObjectClient $value): self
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
