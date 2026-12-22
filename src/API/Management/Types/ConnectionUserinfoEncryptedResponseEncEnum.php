<?php

namespace Auth0\SDK\API\Management\Types;

enum ConnectionUserinfoEncryptedResponseEncEnum: string
{
    case A128CbcHs256 = "A128CBC-HS256";
    case A192CbcHs384 = "A192CBC-HS384";
    case A256CbcHs512 = "A256CBC-HS512";
    case A128Gcm = "A128GCM";
    case A192Gcm = "A192GCM";
    case A256Gcm = "A256GCM";
}
