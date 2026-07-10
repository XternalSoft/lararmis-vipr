<?php

namespace Xternalsoft\LararmisVipr\Connectors;

use Saloon\Contracts\Authenticator;
use Saloon\Http\Auth\HeaderAuthenticator;
use Saloon\Http\Connector;
use Xternalsoft\LararmisVipr\Resources\AssetResource;
use Xternalsoft\LararmisVipr\Resources\AuthResource;
use Xternalsoft\LararmisVipr\Resources\JobResource;
use Xternalsoft\LararmisVipr\Resources\ReportResource;
use Xternalsoft\LararmisVipr\Resources\UserResource;

class LararmisViprConnector extends Connector
{
    public function __construct(
        protected string $baseUrl,
        protected ?string $token = null
    ) {}

    /**
     * Define the base URL.
     */
    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Default headers sent with every request.
     */
    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Set up default authentication.
     * Note: The VIPR API uses the token directly as the header value without Bearer prefix.
     */
    protected function defaultAuth(): ?Authenticator
    {
        if ($this->token) {
            return new HeaderAuthenticator($this->token, 'Authorization');
        }

        return null;
    }

    /*
     |--------------------------------------------------------------------------
     | Resource Shortcuts
     |--------------------------------------------------------------------------
     */

    public function auth(): AuthResource
    {
        return new AuthResource($this);
    }

    public function assets(): AssetResource
    {
        return new AssetResource($this);
    }

    public function users(): UserResource
    {
        return new UserResource($this);
    }

    public function reports(): ReportResource
    {
        return new ReportResource($this);
    }

    public function jobs(): JobResource
    {
        return new JobResource($this);
    }
}
