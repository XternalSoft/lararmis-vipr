<?php

namespace Xternalsoft\LararmisVipr\Requests\Assets;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\AssetSearchResponseData;

class ListAssetsByCursorRequest extends Request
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
        return '/api/v1/assets/cursor';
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

    /**
     * Map the response to the AssetSearchResponseData DTO.
     */
    public function createDtoFromResponse(Response $response): AssetSearchResponseData
    {
        return AssetSearchResponseData::fromResponse($response);
    }
}
