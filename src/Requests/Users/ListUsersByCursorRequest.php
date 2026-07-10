<?php

namespace Xternalsoft\LararmisVipr\Requests\Users;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ListUsersByCursorRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected ?string $cursor = null,
        protected int $pageSize = 10,
        protected ?string $sortOrder = 'asc',
        protected ?string $sortBy = null
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/users/cursor';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'sort_order' => $this->sortOrder,
            'sort_by' => $this->sortBy,
        ], fn ($value) => ! is_null($value));
    }
}
