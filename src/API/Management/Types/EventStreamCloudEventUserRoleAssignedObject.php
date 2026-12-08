<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content.
 */
class EventStreamCloudEventUserRoleAssignedObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventUserRoleAssignedObjectUser $user
     */
    #[JsonProperty('user')]
    private EventStreamCloudEventUserRoleAssignedObjectUser $user;

    /**
     * @var EventStreamCloudEventUserRoleAssignedObjectRole $role
     */
    #[JsonProperty('role')]
    private EventStreamCloudEventUserRoleAssignedObjectRole $role;

    /**
     * @param array{
     *   user: EventStreamCloudEventUserRoleAssignedObjectUser,
     *   role: EventStreamCloudEventUserRoleAssignedObjectRole,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->user = $values['user'];
        $this->role = $values['role'];
    }

    /**
     * @return EventStreamCloudEventUserRoleAssignedObjectUser
     */
    public function getUser(): EventStreamCloudEventUserRoleAssignedObjectUser
    {
        return $this->user;
    }

    /**
     * @param EventStreamCloudEventUserRoleAssignedObjectUser $value
     */
    public function setUser(EventStreamCloudEventUserRoleAssignedObjectUser $value): self
    {
        $this->user = $value;
        $this->_setField('user');
        return $this;
    }

    /**
     * @return EventStreamCloudEventUserRoleAssignedObjectRole
     */
    public function getRole(): EventStreamCloudEventUserRoleAssignedObjectRole
    {
        return $this->role;
    }

    /**
     * @param EventStreamCloudEventUserRoleAssignedObjectRole $value
     */
    public function setRole(EventStreamCloudEventUserRoleAssignedObjectRole $value): self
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
