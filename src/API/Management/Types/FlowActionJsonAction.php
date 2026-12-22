<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionJsonAction: string
{
    case CreateJson = "CREATE_JSON";
    case ParseJson = "PARSE_JSON";
    case SerializeJson = "SERIALIZE_JSON";
}
