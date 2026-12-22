<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionOtpAction: string
{
    case GenerateCode = "GENERATE_CODE";
    case VerifyCode = "VERIFY_CODE";
}
