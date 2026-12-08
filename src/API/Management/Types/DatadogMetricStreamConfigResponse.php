<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Configuration specific to a Datadog destination.
 */
class DatadogMetricStreamConfigResponse extends JsonSerializableType
{
    /**
     * @var string $site Datadog site.
     */
    #[JsonProperty('site')]
    private string $site;

    /**
     * @param array{
     *   site: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->site = $values['site'];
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
    public function __toString(): string
    {
        return $this->toJson();
    }
}
