<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class AuthenticateResponseData
{
    public function __construct(
        public string $token
    ) {}

    public static function fromResponse(Response $response): self
    {
        $data = $response->json();

        return new self(
            token: $data['token'] ?? ''
        );
    }
}
