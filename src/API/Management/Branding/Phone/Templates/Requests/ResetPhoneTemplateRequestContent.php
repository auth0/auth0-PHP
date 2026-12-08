<?php

namespace Auth0\SDK\API\Management\Branding\Phone\Templates\Requests;

use Auth0\SDK\API\Management\Core\Json\JsonSerializableType;

class ResetPhoneTemplateRequestContent extends JsonSerializableType
{
    /**
     * @param array{
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        unset($values);
    }
}
