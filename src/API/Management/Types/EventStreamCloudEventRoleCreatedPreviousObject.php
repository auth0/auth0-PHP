<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\Union;

/**
 * The event content as it was prior to the change described by this event, when applicable.
 */
class EventStreamCloudEventRoleCreatedPreviousObject extends JsonSerializableType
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
     * @var ?string $description An optional description of the role.
     */
    #[JsonProperty('description')]
    private ?string $description;

    /**
     * @var (
     *    value-of<EventStreamCloudEventRoleCreatedPreviousObjectType0Enum>
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectType1Enum>
     * ) $type
     */
    #[JsonProperty('type')]
    private string $type;

    /**
     * @var (
     *    string
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectOwnerId1Enum>
     * )|null $ownerId
     */
    #[JsonProperty('owner_id'), Union('string', 'null')]
    private string|null $ownerId;

    /**
     * @param array{
     *   id: string,
     *   name: string,
     *   type: (
     *    value-of<EventStreamCloudEventRoleCreatedPreviousObjectType0Enum>
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectType1Enum>
     * ),
     *   description?: ?string,
     *   ownerId?: (
     *    string
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectOwnerId1Enum>
     * )|null,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->id = $values['id'];
        $this->name = $values['name'];
        $this->description = $values['description'] ?? null;
        $this->type = $values['type'];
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
     * @return ?string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param ?string $value
     */
    public function setDescription(?string $value = null): self
    {
        $this->description = $value;
        $this->_setField('description');
        return $this;
    }

    /**
     * @return (
     *    value-of<EventStreamCloudEventRoleCreatedPreviousObjectType0Enum>
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectType1Enum>
     * )
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @param (
     *    value-of<EventStreamCloudEventRoleCreatedPreviousObjectType0Enum>
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectType1Enum>
     * ) $value
     */
    public function setType(string $value): self
    {
        $this->type = $value;
        $this->_setField('type');
        return $this;
    }

    /**
     * @return (
     *    string
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectOwnerId1Enum>
     * )|null
     */
    public function getOwnerId(): string|null
    {
        return $this->ownerId;
    }

    /**
     * @param (
     *    string
     *   |value-of<EventStreamCloudEventRoleCreatedPreviousObjectOwnerId1Enum>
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
