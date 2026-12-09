<?php

namespace Auth0\SDK\API\Management\Types;

enum OtlpAuthTypeEnum: string
{
    case Bearer = "bearer";
    case ApiKey = "api_key";
    case Basic = "basic";
}
