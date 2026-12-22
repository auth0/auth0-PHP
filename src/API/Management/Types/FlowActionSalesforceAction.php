<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionSalesforceAction: string
{
    case CreateLead = "CREATE_LEAD";
    case GetLead = "GET_LEAD";
    case SearchLeads = "SEARCH_LEADS";
    case UpdateLead = "UPDATE_LEAD";
}
