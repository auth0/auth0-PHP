<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionJwtAction: string
{
    case DecodeJwt = "DECODE_JWT";
    case SignJwt = "SIGN_JWT";
    case VerifyJwt = "VERIFY_JWT";
}
