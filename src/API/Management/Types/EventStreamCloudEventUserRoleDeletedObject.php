<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content.
 */
class EventStreamCloudEventUserRoleDeletedObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventUserRoleDeletedObjectUser $user
     */
    #[JsonProperty('user')]
    private EventStreamCloudEventUserRoleDeletedObjectUser $user;

    /**
     * @var EventStreamCloudEventUserRoleDeletedObjectRole $role
     */
    #[JsonProperty('role')]
    private EventStreamCloudEventUserRoleDeletedObjectRole $role;

    /**
     * @param array{
     *   user: EventStreamCloudEventUserRoleDeletedObjectUser,
     *   role: EventStreamCloudEventUserRoleDeletedObjectRole,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->user = $values['user'];
        $this->role = $values['role'];
    }

    /**
     * @return EventStreamCloudEventUserRoleDeletedObjectUser
     */
    public function getUser(): EventStreamCloudEventUserRoleDeletedObjectUser
    {
        return $this->user;
    }

    /**
     * @param EventStreamCloudEventUserRoleDeletedObjectUser $value
     */
    public function setUser(EventStreamCloudEventUserRoleDeletedObjectUser $value): self
    {
        $this->user = $value;
        $this->_setField('user');
        return $this;
    }

    /**
     * @return EventStreamCloudEventUserRoleDeletedObjectRole
     */
    public function getRole(): EventStreamCloudEventUserRoleDeletedObjectRole
    {
        return $this->role;
    }

    /**
     * @param EventStreamCloudEventUserRoleDeletedObjectRole $value
     */
    public function setRole(EventStreamCloudEventUserRoleDeletedObjectRole $value): self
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
