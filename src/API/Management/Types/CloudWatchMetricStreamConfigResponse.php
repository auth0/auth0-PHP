<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Configuration specific to an AWS CloudWatch destination.
 */
class CloudWatchMetricStreamConfigResponse extends JsonSerializableType
{
    /**
     * @var string $region AWS commercial region for the CloudWatch endpoint (e.g., "us-east-1"). GovCloud, China and ISO regions are not supported.
     */
    #[JsonProperty('region')]
    private string $region;

    /**
     * @param array{
     *   region: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->region = $values['region'];
    }

    /**
     * @return string
     */
    public function getRegion(): string
    {
        return $this->region;
    }

    /**
     * @param string $value
     */
    public function setRegion(string $value): self
    {
        $this->region = $value;
        $this->_setField('region');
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
