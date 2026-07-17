<?php

namespace Xternalsoft\LararmisVipr\Requests\Users;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class UpdateUserRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PATCH;

    public function __construct(
        protected string $emailAddress,
        protected ?string $displayName = null,
        protected ?string $permissions = null
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/users/'.urlencode($this->emailAddress);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return array_filter([
            'display_name' => $this->displayName,
            'permissions' => $this->permissions,
        ], fn ($value) => ! is_null($value));
    }
}
