<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content.
 */
class EventStreamCloudEventOrgClientUpdatedObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventOrgClientUpdatedObjectOrganization $organization
     */
    #[JsonProperty('organization')]
    private EventStreamCloudEventOrgClientUpdatedObjectOrganization $organization;

    /**
     * @var EventStreamCloudEventOrgClientUpdatedObjectClient $client
     */
    #[JsonProperty('client')]
    private EventStreamCloudEventOrgClientUpdatedObjectClient $client;

    /**
     * @var ?bool $useForMemberAccess When true, this client is used for member access to the organization.
     */
    #[JsonProperty('use_for_member_access')]
    private ?bool $useForMemberAccess;

    /**
     * @param array{
     *   organization: EventStreamCloudEventOrgClientUpdatedObjectOrganization,
     *   client: EventStreamCloudEventOrgClientUpdatedObjectClient,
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
     * @return EventStreamCloudEventOrgClientUpdatedObjectOrganization
     */
    public function getOrganization(): EventStreamCloudEventOrgClientUpdatedObjectOrganization
    {
        return $this->organization;
    }

    /**
     * @param EventStreamCloudEventOrgClientUpdatedObjectOrganization $value
     */
    public function setOrganization(EventStreamCloudEventOrgClientUpdatedObjectOrganization $value): self
    {
        $this->organization = $value;
        $this->_setField('organization');
        return $this;
    }

    /**
     * @return EventStreamCloudEventOrgClientUpdatedObjectClient
     */
    public function getClient(): EventStreamCloudEventOrgClientUpdatedObjectClient
    {
        return $this->client;
    }

    /**
     * @param EventStreamCloudEventOrgClientUpdatedObjectClient $value
     */
    public function setClient(EventStreamCloudEventOrgClientUpdatedObjectClient $value): self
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
