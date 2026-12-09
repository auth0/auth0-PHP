<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Configuration specific to a Datadog destination.
 */
class DatadogMetricStreamConfiguration extends JsonSerializableType
{
    /**
     * @var string $site Datadog site.
     */
    #[JsonProperty('site')]
    private string $site;

    /**
     * @var string $apiKey Datadog API key.
     */
    #[JsonProperty('api_key')]
    private string $apiKey;

    /**
     * @param array{
     *   site: string,
     *   apiKey: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->site = $values['site'];
        $this->apiKey = $values['apiKey'];
    }

    /**
     * @return string
     */
    public function getSite(): string
    {
        return $this->site;
    }

    /**
     * @param string $value
     */
    public function setSite(string $value): self
    {
        $this->site = $value;
        $this->_setField('site');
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
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
