<?php

namespace Auth0\SDK\API\Management\Types;

enum FormNodeTypeEnum: string
{
    case Flow = "FLOW";
    case Router = "ROUTER";
    case Step = "STEP";
}
