<?php

namespace Auth0\SDK\API\Management\Types;

enum EventStreamCloudEventContextOriginTypeEnum: string
{
    case MyOrganizationApi = "my-organization-api";
    case AuthenticationApi = "authentication-api";
    case ManagementApi = "management-api";
    case MyAccountApi = "my-account-api";
    case ScimApi = "scim-api";
}
