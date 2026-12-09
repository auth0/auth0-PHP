<?php

namespace Auth0\SDK\API\Management\Types;

enum MetricStreamMetricTypeEnum: string
{
    case Auth0ApiRequestCount = "auth0.api_request.count";
    case MetricsBridgeApiRequest = "metrics_bridge.api_request";
}
