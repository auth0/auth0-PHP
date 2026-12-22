<?php

namespace Auth0\SDK\API\Management\Types;

enum FlowsVaultConnectionAppIdEnum: string
{
    case Activecampaign = "ACTIVECAMPAIGN";
    case Airtable = "AIRTABLE";
    case Auth0 = "AUTH0";
    case Bigquery = "BIGQUERY";
    case Clearbit = "CLEARBIT";
    case Docusign = "DOCUSIGN";
    case GoogleSheets = "GOOGLE_SHEETS";
    case Http = "HTTP";
    case Hubspot = "HUBSPOT";
    case Jwt = "JWT";
    case Mailchimp = "MAILCHIMP";
    case Mailjet = "MAILJET";
    case Pipedrive = "PIPEDRIVE";
    case Salesforce = "SALESFORCE";
    case Sendgrid = "SENDGRID";
    case Slack = "SLACK";
    case Stripe = "STRIPE";
    case Telegram = "TELEGRAM";
    case Twilio = "TWILIO";
    case Whatsapp = "WHATSAPP";
    case Zapier = "ZAPIER";
}
