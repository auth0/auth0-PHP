<?php

namespace Auth0\SDK\API\Management\Types;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;
use Auth0\SDK\API\Management\Core\Json\JsonProperty;

/**
 * Configuration specific to an AWS CloudWatch destination.
 */
class CloudWatchMetricStreamConfiguration extends JsonSerializableType
{
    /**
     * @var string $region AWS commercial region for the CloudWatch endpoint (e.g., "us-east-1"). GovCloud, China and ISO regions are not supported.
     */
    #[JsonProperty('region')]
    private string $region;

    /**
     * @var string $apiKey CloudWatch API key (bearer token) for an IAM user with cloudwatch:PutMetricData and cloudwatch:CallWithBearerToken.
     */
    #[JsonProperty('api_key')]
    private string $apiKey;

    /**
     * @param array{
     *   region: string,
     *   apiKey: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->region = $values['region'];
        $this->apiKey = $values['apiKey'];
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
