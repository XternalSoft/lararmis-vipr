<?php

namespace Xternalsoft\LararmisVipr\Requests\Assets;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\AssetListResponseData;

class ListAssetsByOffsetRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected int $page = 1,
        protected int $pageSize = 10,
        protected ?string $sortOrder = 'asc',
        protected ?string $sortBy = null
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/assets';
    }

    protected function defaultQuery(): array
    {
        return array_filter([
            'page' => $this->page,
            'page_size' => $this->pageSize,
            'sort_order' => $this->sortOrder,
            'sort_by' => $this->sortBy,
        ], fn ($value) => ! is_null($value));
    }

    /**
     * Map the response to the AssetListResponseData DTO.
     */
    public function createDtoFromResponse(Response $response): AssetListResponseData
    {
        return AssetListResponseData::fromResponse($response);
    }
}
