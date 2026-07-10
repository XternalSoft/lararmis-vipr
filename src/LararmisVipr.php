<?php

namespace Xternalsoft\LararmisVipr;

use Saloon\Http\Faking\MockClient;
use Xternalsoft\LararmisVipr\Connectors\LararmisViprConnector;
use Xternalsoft\LararmisVipr\Resources\AssetResource;
use Xternalsoft\LararmisVipr\Resources\AuthResource;
use Xternalsoft\LararmisVipr\Resources\JobResource;
use Xternalsoft\LararmisVipr\Resources\ReportResource;
use Xternalsoft\LararmisVipr\Resources\UserResource;

class LararmisVipr
{
    protected ?LararmisViprConnector $connector = null;

    protected ?MockClient $mockClient = null;

    public function __construct(
        protected string $baseUrl,
        protected ?string $clientId = null,
        protected ?string $clientSecret = null,
        protected ?string $token = null
    ) {}

    /**
     * Get or instantiate the underlying Saloon Connector.
     */
    public function connector(): LararmisViprConnector
    {
        if (! $this->connector) {
            $token = $this->token;

            // If token is missing, but credentials are provided, perform automatic login.
            if (! $token && $this->clientId && $this->clientSecret) {
                $authConnector = new LararmisViprConnector($this->baseUrl);
                if ($this->mockClient) {
                    $authConnector->withMockClient($this->mockClient);
                }
                $response = $authConnector->auth()->authenticate($this->clientId, $this->clientSecret);

                if ($response->successful()) {
                    $token = $response->json('token');
                }
            }

            $this->connector = new LararmisViprConnector($this->baseUrl, $token);
            if ($this->mockClient) {
                $this->connector->withMockClient($this->mockClient);
            }
        }

        return $this->connector;
    }

    /**
     * Attach a Saloon MockClient to the client's connectors for testing.
     */
    public function withMockClient(MockClient $mockClient): void
    {
        $this->mockClient = $mockClient;
        if ($this->connector) {
            $this->connector->withMockClient($mockClient);
        }
    }

    /**
     * Interact with the Auth endpoints.
     */
    public function auth(): AuthResource
    {
        return $this->connector()->auth();
    }

    /**
     * Interact with the Assets endpoints.
     */
    public function assets(): AssetResource
    {
        return $this->connector()->assets();
    }

    /**
     * Interact with the Users endpoints.
     */
    public function users(): UserResource
    {
        return $this->connector()->users();
    }

    /**
     * Interact with the Reports endpoints.
     */
    public function reports(): ReportResource
    {
        return $this->connector()->reports();
    }

    /**
     * Interact with the Background Jobs endpoints.
     */
    public function jobs(): JobResource
    {
        return $this->connector()->jobs();
    }
}
