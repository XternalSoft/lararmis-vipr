<?php

namespace Xternalsoft\LararmisVipr\Requests\Users;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;
use Xternalsoft\LararmisVipr\Data\UserData;

class CreateUserRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $emailAddress,
        protected ?string $displayName = null,
        protected ?string $permissions = 'user'
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/users';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return array_filter([
            'email_address' => $this->emailAddress,
            'display_name' => $this->displayName,
            'permissions' => $this->permissions,
        ], fn ($value) => ! is_null($value));
    }

    /**
     * Map the response to the UserData DTO.
     */
    public function createDtoFromResponse(Response $response): UserData
    {
        return UserData::fromArray($response->json());
    }
}
