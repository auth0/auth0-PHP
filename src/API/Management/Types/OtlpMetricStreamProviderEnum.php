<?php

namespace Auth0\SDK\API\Management\Types;

enum OtlpMetricStreamProviderEnum: string
{
    case GrafanaCloud = "grafana_cloud";
    case NewRelic = "new_relic";
    case Splunk = "splunk";
    case PrometheusOtlp = "prometheus_otlp";
    case Custom = "custom";
}
