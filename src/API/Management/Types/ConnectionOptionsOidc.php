<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Traits\ConnectionOptionsCommonOidc;
use Auth0\SDK\API\Management\Traits\ConnectionOptionsCommon;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;

/**
 * Options for the 'oidc' connection
 */
class ConnectionOptionsOidc extends JsonSerializableType
{
    use ConnectionOptionsCommonOidc;
    use ConnectionOptionsCommon;

    /**
     * @var ?ConnectionAttributeMapOidc $attributeMap
     */
    #[JsonProperty('attribute_map')]
    private ?ConnectionAttributeMapOidc $attributeMap;

    /**
     * @var ?string $discoveryUrl
     */
    #[JsonProperty('discovery_url')]
    private ?string $discoveryUrl;

    /**
     * @var ?bool $requireUserinfoEncryptedResponse
     */
    #[JsonProperty('require_userinfo_encrypted_response')]
    private ?bool $requireUserinfoEncryptedResponse;

    /**
     * @var ?bool $requireUserinfoSignedResponse
     */
    #[JsonProperty('require_userinfo_signed_response')]
    private ?bool $requireUserinfoSignedResponse;

    /**
     * @var ?value-of<ConnectionTypeEnumOidc> $type
     */
    #[JsonProperty('type')]
    private ?string $type;

    /**
     * @var ?value-of<ConnectionUserinfoEncryptedResponseAlgEnum> $userinfoEncryptedResponseAlg
     */
    #[JsonProperty('userinfo_encrypted_response_alg')]
    private ?string $userinfoEncryptedResponseAlg;

    /**
     * @var ?array<value-of<ConnectionUserinfoEncryptedResponseEncEnum>> $userinfoEncryptedResponseEncs
     */
    #[JsonProperty('userinfo_encrypted_response_encs'), ArrayType(['string'])]
    private ?array $userinfoEncryptedResponseEncs;

    /**
     * @var ?array<value-of<ConnectionUserinfoSignedResponseAlgEnum>> $userinfoSignedResponseAlgs
     */
    #[JsonProperty('userinfo_signed_response_algs'), ArrayType(['string'])]
    private ?array $userinfoSignedResponseAlgs;

    /**
     * @param array{
     *   clientId: string,
     *   authorizationEndpoint?: ?string,
     *   clientSecret?: ?string,
     *   connectionSettings?: ?ConnectionConnectionSettings,
     *   domainAliases?: ?array<string>,
     *   dpopSigningAlg?: ?value-of<ConnectionDpopSigningAlgEnum>,
     *   enablePushedAuthorizationRequests?: ?bool,
     *   iconUrl?: ?string,
     *   idTokenEncryptedResponseAlg?: ?value-of<ConnectionIdTokenEncryptedResponseAlgEnum>,
     *   idTokenEncryptedResponseEncs?: ?array<value-of<ConnectionIdTokenEncryptedResponseEncEnum>>,
     *   idTokenSessionExpirySupported?: ?bool,
     *   idTokenSignedResponseAlgs?: ?array<value-of<ConnectionIdTokenSignedResponseAlgEnum>>,
     *   issuer?: ?string,
     *   jwksUri?: ?string,
     *   oidcMetadata?: ?ConnectionOptionsOidcMetadata,
     *   pushedAuthorizationRequestEndpoint?: ?string,
     *   requireIdTokenEncryptedResponse?: ?bool,
     *   scope?: ?string,
     *   sendBackChannelNonce?: ?bool,
     *   setUserRootAttributes?: ?value-of<ConnectionSetUserRootAttributesEnum>,
     *   tenantDomain?: ?string,
     *   tokenEndpoint?: ?string,
     *   tokenEndpointAuthMethod?: ?value-of<ConnectionTokenEndpointAuthMethodEnum>,
     *   tokenEndpointAuthSigningAlg?: ?value-of<ConnectionTokenEndpointAuthSigningAlgEnum>,
     *   tokenEndpointJwtcaAudFormat?: ?value-of<ConnectionTokenEndpointJwtcaAudFormatEnumOidc>,
     *   upstreamParams?: ?array<string, (
     *    ConnectionUpstreamAlias
     *   |ConnectionUpstreamValue
     * )|null>,
     *   userinfoEndpoint?: ?string,
     *   useOauthSpecScope?: ?bool,
     *   nonPersistentAttrs?: ?array<string>,
     *   attributeMap?: ?ConnectionAttributeMapOidc,
     *   discoveryUrl?: ?string,
     *   requireUserinfoEncryptedResponse?: ?bool,
     *   requireUserinfoSignedResponse?: ?bool,
     *   type?: ?value-of<ConnectionTypeEnumOidc>,
     *   userinfoEncryptedResponseAlg?: ?value-of<ConnectionUserinfoEncryptedResponseAlgEnum>,
     *   userinfoEncryptedResponseEncs?: ?array<value-of<ConnectionUserinfoEncryptedResponseEncEnum>>,
     *   userinfoSignedResponseAlgs?: ?array<value-of<ConnectionUserinfoSignedResponseAlgEnum>>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->authorizationEndpoint = $values['authorizationEndpoint'] ?? null;
        $this->clientId = $values['clientId'];
        $this->clientSecret = $values['clientSecret'] ?? null;
        $this->connectionSettings = $values['connectionSettings'] ?? null;
        $this->domainAliases = $values['domainAliases'] ?? null;
        $this->dpopSigningAlg = $values['dpopSigningAlg'] ?? null;
        $this->enablePushedAuthorizationRequests = $values['enablePushedAuthorizationRequests'] ?? null;
        $this->iconUrl = $values['iconUrl'] ?? null;
        $this->idTokenEncryptedResponseAlg = $values['idTokenEncryptedResponseAlg'] ?? null;
        $this->idTokenEncryptedResponseEncs = $values['idTokenEncryptedResponseEncs'] ?? null;
        $this->idTokenSessionExpirySupported = $values['idTokenSessionExpirySupported'] ?? null;
        $this->idTokenSignedResponseAlgs = $values['idTokenSignedResponseAlgs'] ?? null;
        $this->issuer = $values['issuer'] ?? null;
        $this->jwksUri = $values['jwksUri'] ?? null;
        $this->oidcMetadata = $values['oidcMetadata'] ?? null;
        $this->pushedAuthorizationRequestEndpoint = $values['pushedAuthorizationRequestEndpoint'] ?? null;
        $this->requireIdTokenEncryptedResponse = $values['requireIdTokenEncryptedResponse'] ?? null;
        $this->scope = $values['scope'] ?? null;
        $this->sendBackChannelNonce = $values['sendBackChannelNonce'] ?? null;
        $this->setUserRootAttributes = $values['setUserRootAttributes'] ?? null;
        $this->tenantDomain = $values['tenantDomain'] ?? null;
        $this->tokenEndpoint = $values['tokenEndpoint'] ?? null;
        $this->tokenEndpointAuthMethod = $values['tokenEndpointAuthMethod'] ?? null;
        $this->tokenEndpointAuthSigningAlg = $values['tokenEndpointAuthSigningAlg'] ?? null;
        $this->tokenEndpointJwtcaAudFormat = $values['tokenEndpointJwtcaAudFormat'] ?? null;
        $this->upstreamParams = $values['upstreamParams'] ?? null;
        $this->userinfoEndpoint = $values['userinfoEndpoint'] ?? null;
        $this->useOauthSpecScope = $values['useOauthSpecScope'] ?? null;
        $this->nonPersistentAttrs = $values['nonPersistentAttrs'] ?? null;
        $this->attributeMap = $values['attributeMap'] ?? null;
        $this->discoveryUrl = $values['discoveryUrl'] ?? null;
        $this->requireUserinfoEncryptedResponse = $values['requireUserinfoEncryptedResponse'] ?? null;
        $this->requireUserinfoSignedResponse = $values['requireUserinfoSignedResponse'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->userinfoEncryptedResponseAlg = $values['userinfoEncryptedResponseAlg'] ?? null;
        $this->userinfoEncryptedResponseEncs = $values['userinfoEncryptedResponseEncs'] ?? null;
        $this->userinfoSignedResponseAlgs = $values['userinfoSignedResponseAlgs'] ?? null;
    }

    /**
     * @return ?ConnectionAttributeMapOidc
     */
    public function getAttributeMap(): ?ConnectionAttributeMapOidc
    {
        return $this->attributeMap;
    }

    /**
     * @param ?ConnectionAttributeMapOidc $value
     */
    public function setAttributeMap(?ConnectionAttributeMapOidc $value = null): self
    {
        $this->attributeMap = $value;
        $this->_setField('attributeMap');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getDiscoveryUrl(): ?string
    {
        return $this->discoveryUrl;
    }

    /**
     * @param ?string $value
     */
    public function setDiscoveryUrl(?string $value = null): self
    {
        $this->discoveryUrl = $value;
        $this->_setField('discoveryUrl');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getRequireUserinfoEncryptedResponse(): ?bool
    {
        return $this->requireUserinfoEncryptedResponse;
    }

    /**
     * @param ?bool $value
     */
    public function setRequireUserinfoEncryptedResponse(?bool $value = null): self
    {
        $this->requireUserinfoEncryptedResponse = $value;
        $this->_setField('requireUserinfoEncryptedResponse');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getRequireUserinfoSignedResponse(): ?bool
    {
        return $this->requireUserinfoSignedResponse;
    }

    /**
     * @param ?bool $value
     */
    public function setRequireUserinfoSignedResponse(?bool $value = null): self
    {
        $this->requireUserinfoSignedResponse = $value;
        $this->_setField('requireUserinfoSignedResponse');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionTypeEnumOidc>
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param ?value-of<ConnectionTypeEnumOidc> $value
     */
    public function setType(?string $value = null): self
    {
        $this->type = $value;
        $this->_setField('type');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionUserinfoEncryptedResponseAlgEnum>
     */
    public function getUserinfoEncryptedResponseAlg(): ?string
    {
        return $this->userinfoEncryptedResponseAlg;
    }

    /**
     * @param ?value-of<ConnectionUserinfoEncryptedResponseAlgEnum> $value
     */
    public function setUserinfoEncryptedResponseAlg(?string $value = null): self
    {
        $this->userinfoEncryptedResponseAlg = $value;
        $this->_setField('userinfoEncryptedResponseAlg');
        return $this;
    }

    /**
     * @return ?array<value-of<ConnectionUserinfoEncryptedResponseEncEnum>>
     */
    public function getUserinfoEncryptedResponseEncs(): ?array
    {
        return $this->userinfoEncryptedResponseEncs;
    }

    /**
     * @param ?array<value-of<ConnectionUserinfoEncryptedResponseEncEnum>> $value
     */
    public function setUserinfoEncryptedResponseEncs(?array $value = null): self
    {
        $this->userinfoEncryptedResponseEncs = $value;
        $this->_setField('userinfoEncryptedResponseEncs');
        return $this;
    }

    /**
     * @return ?array<value-of<ConnectionUserinfoSignedResponseAlgEnum>>
     */
    public function getUserinfoSignedResponseAlgs(): ?array
    {
        return $this->userinfoSignedResponseAlgs;
    }

    /**
     * @param ?array<value-of<ConnectionUserinfoSignedResponseAlgEnum>> $value
     */
    public function setUserinfoSignedResponseAlgs(?array $value = null): self
    {
        $this->userinfoSignedResponseAlgs = $value;
        $this->_setField('userinfoSignedResponseAlgs');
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
