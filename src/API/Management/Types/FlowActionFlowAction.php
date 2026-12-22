<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionFlowAction: string
{
    case BooleanCondition = "BOOLEAN_CONDITION";
    case DelayFlow = "DELAY_FLOW";
    case DoNothing = "DO_NOTHING";
    case ErrorMessage = "ERROR_MESSAGE";
    case MapValue = "MAP_VALUE";
    case ReturnJson = "RETURN_JSON";
    case StoreVars = "STORE_VARS";
}
