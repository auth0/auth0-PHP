<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionAuth0Action: string
{
    case CreateUser = "CREATE_USER";
    case GetUser = "GET_USER";
    case UpdateUser = "UPDATE_USER";
    case SendRequest = "SEND_REQUEST";
    case SendEmail = "SEND_EMAIL";
    case SendSms = "SEND_SMS";
    case MakeCall = "MAKE_CALL";
}
