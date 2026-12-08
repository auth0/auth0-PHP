<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Configuration specific to an OTLP destination.
 */
class OtlpMetricStreamConfiguration extends JsonSerializableType
{
    /**
     * @var string $endpoint OTLP endpoint URL.
     */
    #[JsonProperty('endpoint')]
    private string $endpoint;

    /**
     * @var string $apiKey OTLP API key. For AUTH_TYPE_BASIC, use "username:password" format.
     */
    #[JsonProperty('api_key')]
    private string $apiKey;

    /**
     * @var ?value-of<OtlpProtocolEnum> $protocol
     */
    #[JsonProperty('protocol')]
    private ?string $protocol;

    /**
     * @var ?value-of<OtlpAuthTypeEnum> $authType
     */
    #[JsonProperty('auth_type')]
    private ?string $authType;

    /**
     * @var ?string $authHeaderName HTTP header name for authentication (only for auth_type=api_key). Examples: "api-key" (New Relic), "dd-api-key" (Datadog), "X-SF-Token" (Splunk).
     */
    #[JsonProperty('auth_header_name')]
    private ?string $authHeaderName;

    /**
     * @var ?value-of<OtlpMetricStreamProviderEnum> $provider
     */
    #[JsonProperty('provider')]
    private ?string $provider;

    /**
     * @param array{
     *   endpoint: string,
     *   apiKey: string,
     *   protocol?: ?value-of<OtlpProtocolEnum>,
     *   authType?: ?value-of<OtlpAuthTypeEnum>,
     *   authHeaderName?: ?string,
     *   provider?: ?value-of<OtlpMetricStreamProviderEnum>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->endpoint = $values['endpoint'];
        $this->apiKey = $values['apiKey'];
        $this->protocol = $values['protocol'] ?? null;
        $this->authType = $values['authType'] ?? null;
        $this->authHeaderName = $values['authHeaderName'] ?? null;
        $this->provider = $values['provider'] ?? null;
    }

    /**
     * @return string
     */
    public function getEndpoint(): string
    {
        return $this->endpoint;
    }

    /**
     * @param string $value
     */
    public function setEndpoint(string $value): self
    {
        $this->endpoint = $value;
        $this->_setField('endpoint');
        return $this;
    }

    /**
     * @return string
     */
    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    /**
     * @param string $value
     */
    public function setApiKey(string $value): self
    {
        $this->apiKey = $value;
        $this->_setField('apiKey');
        return $this;
    }

    /**
     * @return ?value-of<OtlpProtocolEnum>
     */
    public function getProtocol(): ?string
    {
        return $this->protocol;
    }

    /**
     * @param ?value-of<OtlpProtocolEnum> $value
     */
    public function setProtocol(?string $value = null): self
    {
        $this->protocol = $value;
        $this->_setField('protocol');
        return $this;
    }

    /**
     * @return ?value-of<OtlpAuthTypeEnum>
     */
    public function getAuthType(): ?string
    {
        return $this->authType;
    }

    /**
     * @param ?value-of<OtlpAuthTypeEnum> $value
     */
    public function setAuthType(?string $value = null): self
    {
        $this->authType = $value;
        $this->_setField('authType');
        return $this;
    }

    /**
     * @return ?string
     */
    public function getAuthHeaderName(): ?string
    {
        return $this->authHeaderName;
    }

    /**
     * @param ?string $value
     */
    public function setAuthHeaderName(?string $value = null): self
    {
        $this->authHeaderName = $value;
        $this->_setField('authHeaderName');
        return $this;
    }

    /**
     * @return ?value-of<OtlpMetricStreamProviderEnum>
     */
    public function getProvider(): ?string
    {
        return $this->provider;
    }

    /**
     * @param ?value-of<OtlpMetricStreamProviderEnum> $value
     */
    public function setProvider(?string $value = null): self
    {
        $this->provider = $value;
        $this->_setField('provider');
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
