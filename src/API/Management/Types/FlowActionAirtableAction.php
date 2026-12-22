<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionAirtableAction: string
{
    case CreateRecord = "CREATE_RECORD";
    case ListRecords = "LIST_RECORDS";
    case UpdateRecord = "UPDATE_RECORD";
}
