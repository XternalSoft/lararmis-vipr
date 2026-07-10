<?php

namespace Xternalsoft\LararmisVipr\Requests\Auth;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetTokenInfoRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/token_info';
    }
}
