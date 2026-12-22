<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionStripeAction: string
{
    case AddTaxId = "ADD_TAX_ID";
    case CreateCustomer = "CREATE_CUSTOMER";
    case CreatePortalSession = "CREATE_PORTAL_SESSION";
    case DeleteTaxId = "DELETE_TAX_ID";
    case FindCustomers = "FIND_CUSTOMERS";
    case GetCustomer = "GET_CUSTOMER";
    case UpdateCustomer = "UPDATE_CUSTOMER";
}
