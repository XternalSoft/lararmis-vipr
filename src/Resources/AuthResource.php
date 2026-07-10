<?php

namespace Xternalsoft\LararmisVipr\Resources;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Requests\Auth\AuthenticateRequest;
use Xternalsoft\LararmisVipr\Requests\Auth\GetTokenInfoRequest;

class AuthResource extends BaseResource
{
    /**
     * Authenticate and exchange client credentials for a JWT token.
     */
    public function authenticate(string $clientId, string $clientSecret): Response
    {
        return $this->connector->send(new AuthenticateRequest($clientId, $clientSecret));
    }

    /**
     * Get info about the current authenticated token/session.
     */
    public function tokenInfo(): Response
    {
        return $this->connector->send(new GetTokenInfoRequest);
    }
}
