<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

class PageComponentAuth0MyOrganizationSsoProviderManagement extends JsonSerializableType
{
    /**
     * @var ?PageComponentAuth0MyOrganizationSsoProviderManagementConfig $config
     */
    #[JsonProperty('config')]
    private ?PageComponentAuth0MyOrganizationSsoProviderManagementConfig $config;

    /**
     * @param array{
     *   config?: ?PageComponentAuth0MyOrganizationSsoProviderManagementConfig,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->config = $values['config'] ?? null;
    }

    /**
     * @return ?PageComponentAuth0MyOrganizationSsoProviderManagementConfig
     */
    public function getConfig(): ?PageComponentAuth0MyOrganizationSsoProviderManagementConfig
    {
        return $this->config;
    }

    /**
     * @param ?PageComponentAuth0MyOrganizationSsoProviderManagementConfig $value
     */
    public function setConfig(?PageComponentAuth0MyOrganizationSsoProviderManagementConfig $value = null): self
    {
        $this->config = $value;
        $this->_setField('config');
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
