<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * The event content as it was prior to the change described by this event, when applicable.
 */
class EventStreamCloudEventUserRoleDeletedPreviousObject extends JsonSerializableType
{
    /**
     * @var EventStreamCloudEventUserRoleDeletedPreviousObjectUser $user
     */
    #[JsonProperty('user')]
    private EventStreamCloudEventUserRoleDeletedPreviousObjectUser $user;

    /**
     * @var EventStreamCloudEventUserRoleDeletedPreviousObjectRole $role
     */
    #[JsonProperty('role')]
    private EventStreamCloudEventUserRoleDeletedPreviousObjectRole $role;

    /**
     * @param array{
     *   user: EventStreamCloudEventUserRoleDeletedPreviousObjectUser,
     *   role: EventStreamCloudEventUserRoleDeletedPreviousObjectRole,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->user = $values['user'];
        $this->role = $values['role'];
    }

    /**
     * @return EventStreamCloudEventUserRoleDeletedPreviousObjectUser
     */
    public function getUser(): EventStreamCloudEventUserRoleDeletedPreviousObjectUser
    {
        return $this->user;
    }

    /**
     * @param EventStreamCloudEventUserRoleDeletedPreviousObjectUser $value
     */
    public function setUser(EventStreamCloudEventUserRoleDeletedPreviousObjectUser $value): self
    {
        $this->user = $value;
        $this->_setField('user');
        return $this;
    }

    /**
     * @return EventStreamCloudEventUserRoleDeletedPreviousObjectRole
     */
    public function getRole(): EventStreamCloudEventUserRoleDeletedPreviousObjectRole
    {
        return $this->role;
    }

    /**
     * @param EventStreamCloudEventUserRoleDeletedPreviousObjectRole $value
     */
    public function setRole(EventStreamCloudEventUserRoleDeletedPreviousObjectRole $value): self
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
