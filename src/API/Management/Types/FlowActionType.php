<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowActionType: string
{
    case Activecampaign = "ACTIVECAMPAIGN";
    case Airtable = "AIRTABLE";
    case Auth0 = "AUTH0";
    case Bigquery = "BIGQUERY";
    case Clearbit = "CLEARBIT";
    case Email = "EMAIL";
    case Flow = "FLOW";
    case GoogleSheets = "GOOGLE_SHEETS";
    case Http = "HTTP";
    case Hubspot = "HUBSPOT";
    case Json = "JSON";
    case Jwt = "JWT";
    case Mailchimp = "MAILCHIMP";
    case Mailjet = "MAILJET";
    case Otp = "OTP";
    case Pipedrive = "PIPEDRIVE";
    case Salesforce = "SALESFORCE";
    case Sendgrid = "SENDGRID";
    case Slack = "SLACK";
    case Stripe = "STRIPE";
    case Telegram = "TELEGRAM";
    case Twilio = "TWILIO";
    case Whatsapp = "WHATSAPP";
    case Xml = "XML";
    case Zapier = "ZAPIER";
}
