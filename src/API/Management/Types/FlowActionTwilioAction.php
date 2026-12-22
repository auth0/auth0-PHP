<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionTwilioAction: string
{
    case MakeCall = "MAKE_CALL";
    case SendSms = "SEND_SMS";
}
