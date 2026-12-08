<?php

namespace Auth0\SDK\API\Management\Types;

enum OtlpProtocolEnum: string
{
    case Http = "http";
    case Grpc = "grpc";
}
