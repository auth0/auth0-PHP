<?php

namespace Auth0\SDK\API\Management\Types;

enum FormFieldPaymentConfigChargeTypeEnum: string
{
    case OneOff = "ONE_OFF";
    case Subscription = "SUBSCRIPTION";
}
