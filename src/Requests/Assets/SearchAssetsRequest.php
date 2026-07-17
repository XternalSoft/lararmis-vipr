<?php

namespace Xternalsoft\LararmisVipr\Requests\Assets;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;
use Xternalsoft\LararmisVipr\Data\AssetSearchResponseData;

class SearchAssetsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  array<int, mixed>  $filters
     */
    public function __construct(
        protected array $filters = [],
        protected ?string $cursor = null,
        protected int $pageSize = 10,
        protected ?string $sortOrder = 'asc'
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/assets/search';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return array_filter([
            'filters' => $this->filters,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'sort_order' => $this->sortOrder,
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
