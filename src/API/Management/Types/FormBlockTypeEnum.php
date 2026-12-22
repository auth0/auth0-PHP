<?php

namespace Auth0\SDK\API\Management\Types;

enum FormBlockTypeEnum: string
{
    case Divider = "DIVIDER";
    case Html = "HTML";
    case Image = "IMAGE";
    case JumpButton = "JUMP_BUTTON";
    case ResendButton = "RESEND_BUTTON";
    case NextButton = "NEXT_BUTTON";
    case PreviousButton = "PREVIOUS_BUTTON";
    case RichText = "RICH_TEXT";
}
