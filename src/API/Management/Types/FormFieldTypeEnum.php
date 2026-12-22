<?php

namespace Auth0\SDK\API\Management\Types;

enum FormFieldTypeEnum: string
{
    case Boolean = "BOOLEAN";
    case Cards = "CARDS";
    case Choice = "CHOICE";
    case Custom = "CUSTOM";
    case Date = "DATE";
    case Dropdown = "DROPDOWN";
    case Email = "EMAIL";
    case File = "FILE";
    case Legal = "LEGAL";
    case Number = "NUMBER";
    case Password = "PASSWORD";
    case Payment = "PAYMENT";
    case Social = "SOCIAL";
    case Tel = "TEL";
    case Text = "TEXT";
    case Url = "URL";
}
