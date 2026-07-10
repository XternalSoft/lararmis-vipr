<?php

namespace Xternalsoft\LararmisVipr\Requests\Users;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteUserRequest extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected string $emailAddress
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/users/'.urlencode($this->emailAddress);
    }
}
