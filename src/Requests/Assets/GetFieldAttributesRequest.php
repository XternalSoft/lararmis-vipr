<?php

namespace Xternalsoft\LararmisVipr\Requests\Assets;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class GetFieldAttributesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $fieldName,
        protected ?string $cursor = null,
        protected int $pageSize = 10,
        protected ?string $sortOrder = 'asc',
        protected ?string $sortBy = 'value'
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/assets/fields';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return array_filter([
            'field_name' => $this->fieldName,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'sort_order' => $this->sortOrder,
            'sort_by' => $this->sortBy,
        ], fn ($value) => ! is_null($value));
    }
}
