<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionHubspotAction: string
{
    case EnrollContact = "ENROLL_CONTACT";
    case GetContact = "GET_CONTACT";
    case UpsertContact = "UPSERT_CONTACT";
}
