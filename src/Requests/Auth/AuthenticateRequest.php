<?php

namespace Xternalsoft\LararmisVipr\Requests\Auth;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;
use Xternalsoft\LararmisVipr\Data\AuthenticateResponseData;

class AuthenticateRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $clientId,
        protected string $clientSecret
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/authenticate';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
        ];
    }

    /**
     * Map the response to the AuthenticateResponseData DTO.
     */
    public function createDtoFromResponse(Response $response): AuthenticateResponseData
    {
        return AuthenticateResponseData::fromResponse($response);
    }
}
