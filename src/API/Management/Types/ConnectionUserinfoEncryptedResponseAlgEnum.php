<?php

namespace Auth0\SDK\API\Management\Types;

enum ConnectionUserinfoEncryptedResponseAlgEnum: string
{
    case RsaOaep256 = "RSA-OAEP-256";
    case RsaOaep384 = "RSA-OAEP-384";
    case RsaOaep512 = "RSA-OAEP-512";
    case EcdhEs = "ECDH-ES";
    case EcdhEsA128Kw = "ECDH-ES+A128KW";
    case EcdhEsA192Kw = "ECDH-ES+A192KW";
    case EcdhEsA256Kw = "ECDH-ES+A256KW";
}
