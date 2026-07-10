<?php

namespace Xternalsoft\LararmisVipr\Requests\Users;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\UserData;

class GetUserRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $emailAddress
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/users/'.urlencode($this->emailAddress);
    }

    /**
     * Map the response to the UserData DTO.
     */
    public function createDtoFromResponse(Response $response): UserData
    {
        return UserData::fromArray($response->json());
    }
}
