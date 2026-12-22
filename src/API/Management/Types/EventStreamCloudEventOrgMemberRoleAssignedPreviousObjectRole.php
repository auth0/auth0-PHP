<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\Union;

/**
 * The role assigned to the user in the organization.
 */
class EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRole extends JsonSerializableType
{
    /**
     * @var string $id The ID of the role.
     */
    #[JsonProperty('id')]
    private string $id;

    /**
     * @var string $name The name of the role.
     */
    #[JsonProperty('name')]
    private string $name;

    /**
     * @var (
     *    value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType0Enum>
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType1Enum>
     * )|null $type
     */
    #[JsonProperty('type'), Union('string', 'null')]
    private string|null $type;

    /**
     * @var (
     *    string
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleOwnerId1Enum>
     * )|null $ownerId
     */
    #[JsonProperty('owner_id'), Union('string', 'null')]
    private string|null $ownerId;

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   type?: (
     *    value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType0Enum>
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType1Enum>
     * )|null,
     *   ownerId?: (
     *    string
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleOwnerId1Enum>
     * )|null,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->type = $values['type'] ?? null;
        $this->ownerId = $values['ownerId'] ?? null;
    }

    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @param string $value
     */
    public function setId(string $value): self
    {
        $this->id = $value;
        $this->_setField('id');
        return $this;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $value
     */
    public function setName(string $value): self
    {
        $this->name = $value;
        $this->_setField('name');
        return $this;
    }

    /**
     * @return (
     *    value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType0Enum>
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType1Enum>
     * )|null
     */
    public function getType(): string|null
    {
        return $this->type;
    }

    /**
     * @param (
     *    value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType0Enum>
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleType1Enum>
     * )|null $value
     */
    public function setType(string|null $value = null): self
    {
        $this->type = $value;
        $this->_setField('type');
        return $this;
    }

    /**
     * @return (
     *    string
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleOwnerId1Enum>
     * )|null
     */
    public function getOwnerId(): string|null
    {
        return $this->ownerId;
    }

    /**
     * @param (
     *    string
     *   |value-of<EventStreamCloudEventOrgMemberRoleAssignedPreviousObjectRoleOwnerId1Enum>
     * )|null $value
     */
    public function setOwnerId(string|null $value = null): self
    {
        $this->ownerId = $value;
        $this->_setField('ownerId');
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
