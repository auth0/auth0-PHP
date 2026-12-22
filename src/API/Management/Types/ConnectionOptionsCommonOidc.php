<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;
use Auth0\SDK\API\Management\Core\Types\ArrayType;
use Auth0\SDK\API\Management\Core\Types\Union;

/**
 * common options for OIDC connections
 */
class ConnectionOptionsCommonOidc extends JsonSerializableType
{
    /**
     * @var ?string $authorizationEndpoint
     */
    #[JsonProperty('authorization_endpoint')]
    private ?string $authorizationEndpoint;

    /**
     * @var string $clientId
     */
    #[JsonProperty('client_id')]
    private string $clientId;

    /**
     * @var ?string $clientSecret
     */
    #[JsonProperty('client_secret')]
    private ?string $clientSecret;

    /**
     * @var ?ConnectionConnectionSettings $connectionSettings
     */
    #[JsonProperty('connection_settings')]
    private ?ConnectionConnectionSettings $connectionSettings;

    /**
     * @var ?array<string> $domainAliases
     */
    #[JsonProperty('domain_aliases'), ArrayType(['string'])]
    private ?array $domainAliases;

    /**
     * @var ?value-of<ConnectionDpopSigningAlgEnum> $dpopSigningAlg
     */
    #[JsonProperty('dpop_signing_alg')]
    private ?string $dpopSigningAlg;

    /**
     * @var ?bool $enablePushedAuthorizationRequests
     */
    #[JsonProperty('enable_pushed_authorization_requests')]
    private ?bool $enablePushedAuthorizationRequests;

    /**
     * @var ?string $iconUrl
     */
    #[JsonProperty('icon_url')]
    private ?string $iconUrl;

    /**
     * @var ?value-of<ConnectionIdTokenEncryptedResponseAlgEnum> $idTokenEncryptedResponseAlg
     */
    #[JsonProperty('id_token_encrypted_response_alg')]
    private ?string $idTokenEncryptedResponseAlg;

    /**
     * @var ?array<value-of<ConnectionIdTokenEncryptedResponseEncEnum>> $idTokenEncryptedResponseEncs
     */
    #[JsonProperty('id_token_encrypted_response_encs'), ArrayType(['string'])]
    private ?array $idTokenEncryptedResponseEncs;

    /**
     * @var ?bool $idTokenSessionExpirySupported
     */
    #[JsonProperty('id_token_session_expiry_supported')]
    private ?bool $idTokenSessionExpirySupported;

    /**
     * @var ?array<value-of<ConnectionIdTokenSignedResponseAlgEnum>> $idTokenSignedResponseAlgs
     */
    #[JsonProperty('id_token_signed_response_algs'), ArrayType(['string'])]
    private ?array $idTokenSignedResponseAlgs;

    /**
     * @var ?string $issuer
     */
    #[JsonProperty('issuer')]
    private ?string $issuer;

    /**
     * @var ?string $jwksUri
     */
    #[JsonProperty('jwks_uri')]
    private ?string $jwksUri;

    /**
     * @var ?ConnectionOptionsOidcMetadata $oidcMetadata
     */
    #[JsonProperty('oidc_metadata')]
    private ?ConnectionOptionsOidcMetadata $oidcMetadata;

    /**
     * @var ?string $pushedAuthorizationRequestEndpoint
     */
    #[JsonProperty('pushed_authorization_request_endpoint')]
    private ?string $pushedAuthorizationRequestEndpoint;

    /**
     * @var ?bool $requireIdTokenEncryptedResponse
     */
    #[JsonProperty('require_id_token_encrypted_response')]
    private ?bool $requireIdTokenEncryptedResponse;

    /**
     * @var ?string $scope
     */
    #[JsonProperty('scope')]
    private ?string $scope;

    /**
     * @var ?bool $sendBackChannelNonce
     */
    #[JsonProperty('send_back_channel_nonce')]
    private ?bool $sendBackChannelNonce;

    /**
     * @var ?value-of<ConnectionSetUserRootAttributesEnum> $setUserRootAttributes
     */
    #[JsonProperty('set_user_root_attributes')]
    private ?string $setUserRootAttributes;

    /**
     * @var ?string $tenantDomain
     */
    #[JsonProperty('tenant_domain')]
    private ?string $tenantDomain;

    /**
     * @var ?string $tokenEndpoint
     */
    #[JsonProperty('token_endpoint')]
    private ?string $tokenEndpoint;

    /**
     * @var ?value-of<ConnectionTokenEndpointAuthMethodEnum> $tokenEndpointAuthMethod
     */
    #[JsonProperty('token_endpoint_auth_method')]
    private ?string $tokenEndpointAuthMethod;

    /**
     * @var ?value-of<ConnectionTokenEndpointAuthSigningAlgEnum> $tokenEndpointAuthSigningAlg
     */
    #[JsonProperty('token_endpoint_auth_signing_alg')]
    private ?string $tokenEndpointAuthSigningAlg;

    /**
     * @var ?value-of<ConnectionTokenEndpointJwtcaAudFormatEnumOidc> $tokenEndpointJwtcaAudFormat
     */
    #[JsonProperty('token_endpoint_jwtca_aud_format')]
    private ?string $tokenEndpointJwtcaAudFormat;

    /**
     * @var ?array<string, (
     *    ConnectionUpstreamAlias
     *   |ConnectionUpstreamValue
     * )|null> $upstreamParams
     */
    #[JsonProperty('upstream_params'), ArrayType(['string' => new Union(new Union(ConnectionUpstreamAlias::class, ConnectionUpstreamValue::class), 'null')])]
    private ?array $upstreamParams;

    /**
     * @var ?string $userinfoEndpoint
     */
    #[JsonProperty('userinfo_endpoint')]
    private ?string $userinfoEndpoint;

    /**
     * @var ?bool $useOauthSpecScope
     */
    #[JsonProperty('useOauthSpecScope')]
    private ?bool $useOauthSpecScope;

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
    }

    /**
     * @return ?string
     */
    public function getAuthorizationEndpoint(): ?string
    {
        return $this->authorizationEndpoint;
    }

    /**
     * @param ?string $value
     */
    public function setAuthorizationEndpoint(?string $value = null): self
    {
        $this->authorizationEndpoint = $value;
        $this->_setField('authorizationEndpoint');
        return $this;
    }

    /**
     * @return string
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }

    /**
     * @param string $value
     */
    public function setClientId(string $value): self
    {
        $this->clientId = $value;
        $this->_setField('clientId');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getClientSecret(): ?string
    {
        return $this->clientSecret;
    }

    /**
     * @param ?string $value
     */
    public function setClientSecret(?string $value = null): self
    {
        $this->clientSecret = $value;
        $this->_setField('clientSecret');
        return $this;
    }

    /**
     * @return ?ConnectionConnectionSettings
     */
    public function getConnectionSettings(): ?ConnectionConnectionSettings
    {
        return $this->connectionSettings;
    }

    /**
     * @param ?ConnectionConnectionSettings $value
     */
    public function setConnectionSettings(?ConnectionConnectionSettings $value = null): self
    {
        $this->connectionSettings = $value;
        $this->_setField('connectionSettings');
        return $this;
    }

    /**
     * @return ?array<string>
     */
    public function getDomainAliases(): ?array
    {
        return $this->domainAliases;
    }

    /**
     * @param ?array<string> $value
     */
    public function setDomainAliases(?array $value = null): self
    {
        $this->domainAliases = $value;
        $this->_setField('domainAliases');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionDpopSigningAlgEnum>
     */
    public function getDpopSigningAlg(): ?string
    {
        return $this->dpopSigningAlg;
    }

    /**
     * @param ?value-of<ConnectionDpopSigningAlgEnum> $value
     */
    public function setDpopSigningAlg(?string $value = null): self
    {
        $this->dpopSigningAlg = $value;
        $this->_setField('dpopSigningAlg');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getEnablePushedAuthorizationRequests(): ?bool
    {
        return $this->enablePushedAuthorizationRequests;
    }

    /**
     * @param ?bool $value
     */
    public function setEnablePushedAuthorizationRequests(?bool $value = null): self
    {
        $this->enablePushedAuthorizationRequests = $value;
        $this->_setField('enablePushedAuthorizationRequests');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getIconUrl(): ?string
    {
        return $this->iconUrl;
    }

    /**
     * @param ?string $value
     */
    public function setIconUrl(?string $value = null): self
    {
        $this->iconUrl = $value;
        $this->_setField('iconUrl');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionIdTokenEncryptedResponseAlgEnum>
     */
    public function getIdTokenEncryptedResponseAlg(): ?string
    {
        return $this->idTokenEncryptedResponseAlg;
    }

    /**
     * @param ?value-of<ConnectionIdTokenEncryptedResponseAlgEnum> $value
     */
    public function setIdTokenEncryptedResponseAlg(?string $value = null): self
    {
        $this->idTokenEncryptedResponseAlg = $value;
        $this->_setField('idTokenEncryptedResponseAlg');
        return $this;
    }

    /**
     * @return ?array<value-of<ConnectionIdTokenEncryptedResponseEncEnum>>
     */
    public function getIdTokenEncryptedResponseEncs(): ?array
    {
        return $this->idTokenEncryptedResponseEncs;
    }

    /**
     * @param ?array<value-of<ConnectionIdTokenEncryptedResponseEncEnum>> $value
     */
    public function setIdTokenEncryptedResponseEncs(?array $value = null): self
    {
        $this->idTokenEncryptedResponseEncs = $value;
        $this->_setField('idTokenEncryptedResponseEncs');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getIdTokenSessionExpirySupported(): ?bool
    {
        return $this->idTokenSessionExpirySupported;
    }

    /**
     * @param ?bool $value
     */
    public function setIdTokenSessionExpirySupported(?bool $value = null): self
    {
        $this->idTokenSessionExpirySupported = $value;
        $this->_setField('idTokenSessionExpirySupported');
        return $this;
    }

    /**
     * @return ?array<value-of<ConnectionIdTokenSignedResponseAlgEnum>>
     */
    public function getIdTokenSignedResponseAlgs(): ?array
    {
        return $this->idTokenSignedResponseAlgs;
    }

    /**
     * @param ?array<value-of<ConnectionIdTokenSignedResponseAlgEnum>> $value
     */
    public function setIdTokenSignedResponseAlgs(?array $value = null): self
    {
        $this->idTokenSignedResponseAlgs = $value;
        $this->_setField('idTokenSignedResponseAlgs');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getIssuer(): ?string
    {
        return $this->issuer;
    }

    /**
     * @param ?string $value
     */
    public function setIssuer(?string $value = null): self
    {
        $this->issuer = $value;
        $this->_setField('issuer');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getJwksUri(): ?string
    {
        return $this->jwksUri;
    }

    /**
     * @param ?string $value
     */
    public function setJwksUri(?string $value = null): self
    {
        $this->jwksUri = $value;
        $this->_setField('jwksUri');
        return $this;
    }

    /**
     * @return ?ConnectionOptionsOidcMetadata
     */
    public function getOidcMetadata(): ?ConnectionOptionsOidcMetadata
    {
        return $this->oidcMetadata;
    }

    /**
     * @param ?ConnectionOptionsOidcMetadata $value
     */
    public function setOidcMetadata(?ConnectionOptionsOidcMetadata $value = null): self
    {
        $this->oidcMetadata = $value;
        $this->_setField('oidcMetadata');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getPushedAuthorizationRequestEndpoint(): ?string
    {
        return $this->pushedAuthorizationRequestEndpoint;
    }

    /**
     * @param ?string $value
     */
    public function setPushedAuthorizationRequestEndpoint(?string $value = null): self
    {
        $this->pushedAuthorizationRequestEndpoint = $value;
        $this->_setField('pushedAuthorizationRequestEndpoint');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getRequireIdTokenEncryptedResponse(): ?bool
    {
        return $this->requireIdTokenEncryptedResponse;
    }

    /**
     * @param ?bool $value
     */
    public function setRequireIdTokenEncryptedResponse(?bool $value = null): self
    {
        $this->requireIdTokenEncryptedResponse = $value;
        $this->_setField('requireIdTokenEncryptedResponse');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getScope(): ?string
    {
        return $this->scope;
    }

    /**
     * @param ?string $value
     */
    public function setScope(?string $value = null): self
    {
        $this->scope = $value;
        $this->_setField('scope');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getSendBackChannelNonce(): ?bool
    {
        return $this->sendBackChannelNonce;
    }

    /**
     * @param ?bool $value
     */
    public function setSendBackChannelNonce(?bool $value = null): self
    {
        $this->sendBackChannelNonce = $value;
        $this->_setField('sendBackChannelNonce');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionSetUserRootAttributesEnum>
     */
    public function getSetUserRootAttributes(): ?string
    {
        return $this->setUserRootAttributes;
    }

    /**
     * @param ?value-of<ConnectionSetUserRootAttributesEnum> $value
     */
    public function setSetUserRootAttributes(?string $value = null): self
    {
        $this->setUserRootAttributes = $value;
        $this->_setField('setUserRootAttributes');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getTenantDomain(): ?string
    {
        return $this->tenantDomain;
    }

    /**
     * @param ?string $value
     */
    public function setTenantDomain(?string $value = null): self
    {
        $this->tenantDomain = $value;
        $this->_setField('tenantDomain');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getTokenEndpoint(): ?string
    {
        return $this->tokenEndpoint;
    }

    /**
     * @param ?string $value
     */
    public function setTokenEndpoint(?string $value = null): self
    {
        $this->tokenEndpoint = $value;
        $this->_setField('tokenEndpoint');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionTokenEndpointAuthMethodEnum>
     */
    public function getTokenEndpointAuthMethod(): ?string
    {
        return $this->tokenEndpointAuthMethod;
    }

    /**
     * @param ?value-of<ConnectionTokenEndpointAuthMethodEnum> $value
     */
    public function setTokenEndpointAuthMethod(?string $value = null): self
    {
        $this->tokenEndpointAuthMethod = $value;
        $this->_setField('tokenEndpointAuthMethod');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionTokenEndpointAuthSigningAlgEnum>
     */
    public function getTokenEndpointAuthSigningAlg(): ?string
    {
        return $this->tokenEndpointAuthSigningAlg;
    }

    /**
     * @param ?value-of<ConnectionTokenEndpointAuthSigningAlgEnum> $value
     */
    public function setTokenEndpointAuthSigningAlg(?string $value = null): self
    {
        $this->tokenEndpointAuthSigningAlg = $value;
        $this->_setField('tokenEndpointAuthSigningAlg');
        return $this;
    }

    /**
     * @return ?value-of<ConnectionTokenEndpointJwtcaAudFormatEnumOidc>
     */
    public function getTokenEndpointJwtcaAudFormat(): ?string
    {
        return $this->tokenEndpointJwtcaAudFormat;
    }

    /**
     * @param ?value-of<ConnectionTokenEndpointJwtcaAudFormatEnumOidc> $value
     */
    public function setTokenEndpointJwtcaAudFormat(?string $value = null): self
    {
        $this->tokenEndpointJwtcaAudFormat = $value;
        $this->_setField('tokenEndpointJwtcaAudFormat');
        return $this;
    }

    /**
     * @return ?array<string, (
     *    ConnectionUpstreamAlias
     *   |ConnectionUpstreamValue
     * )|null>
     */
    public function getUpstreamParams(): ?array
    {
        return $this->upstreamParams;
    }

    /**
     * @param ?array<string, (
     *    ConnectionUpstreamAlias
     *   |ConnectionUpstreamValue
     * )|null> $value
     */
    public function setUpstreamParams(?array $value = null): self
    {
        $this->upstreamParams = $value;
        $this->_setField('upstreamParams');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getUserinfoEndpoint(): ?string
    {
        return $this->userinfoEndpoint;
    }

    /**
     * @param ?string $value
     */
    public function setUserinfoEndpoint(?string $value = null): self
    {
        $this->userinfoEndpoint = $value;
        $this->_setField('userinfoEndpoint');
        return $this;
    }

    /**
     * @return ?bool
     */
    public function getUseOauthSpecScope(): ?bool
    {
        return $this->useOauthSpecScope;
    }

    /**
     * @param ?bool $value
     */
    public function setUseOauthSpecScope(?bool $value = null): self
    {
        $this->useOauthSpecScope = $value;
        $this->_setField('useOauthSpecScope');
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
