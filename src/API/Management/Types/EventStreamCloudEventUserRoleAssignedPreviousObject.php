<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content as it was prior to the change described by this event, when applicable.
 */
class EventStreamCloudEventUserRoleAssignedPreviousObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventUserRoleAssignedPreviousObjectUser $user
     */
    #[JsonProperty('user')]
    private EventStreamCloudEventUserRoleAssignedPreviousObjectUser $user;

    /**
     * @var EventStreamCloudEventUserRoleAssignedPreviousObjectRole $role
     */
    #[JsonProperty('role')]
    private EventStreamCloudEventUserRoleAssignedPreviousObjectRole $role;

    /**
     * @param array{
     *   user: EventStreamCloudEventUserRoleAssignedPreviousObjectUser,
     *   role: EventStreamCloudEventUserRoleAssignedPreviousObjectRole,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->user = $values['user'];
        $this->role = $values['role'];
    }

    /**
     * @return EventStreamCloudEventUserRoleAssignedPreviousObjectUser
     */
    public function getUser(): EventStreamCloudEventUserRoleAssignedPreviousObjectUser
    {
        return $this->user;
    }

    /**
     * @param EventStreamCloudEventUserRoleAssignedPreviousObjectUser $value
     */
    public function setUser(EventStreamCloudEventUserRoleAssignedPreviousObjectUser $value): self
    {
        $this->user = $value;
        $this->_setField('user');
        return $this;
    }

    /**
     * @return EventStreamCloudEventUserRoleAssignedPreviousObjectRole
     */
    public function getRole(): EventStreamCloudEventUserRoleAssignedPreviousObjectRole
    {
        return $this->role;
    }

    /**
     * @param EventStreamCloudEventUserRoleAssignedPreviousObjectRole $value
     */
    public function setRole(EventStreamCloudEventUserRoleAssignedPreviousObjectRole $value): self
    {
        $this->role = $value;
        $this->_setField('role');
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
