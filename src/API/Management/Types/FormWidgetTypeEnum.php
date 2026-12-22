<?php

namespace Auth0\SDK\API\Management\Types;

enum FormWidgetTypeEnum: string
{
    case Auth0VerifiableCredentials = "AUTH0_VERIFIABLE_CREDENTIALS";
    case GmapsAddress = "GMAPS_ADDRESS";
    case Recaptcha = "RECAPTCHA";
}
