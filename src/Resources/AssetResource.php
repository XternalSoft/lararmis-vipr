<?php

namespace Xternalsoft\LararmisVipr\Resources;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Requests\Assets\GetAssetRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\GetFieldAttributesRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\ListAssetsByCursorRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\ListAssetsByOffsetRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\SearchAssetsRequest;

class AssetResource extends BaseResource
{
    /**
     * List assets with offset-based pagination.
     */
    public function list(int $page = 1, int $pageSize = 10, ?string $sortOrder = 'asc', ?string $sortBy = null): Response
    {
        return $this->connector->send(new ListAssetsByOffsetRequest($page, $pageSize, $sortOrder, $sortBy));
    }

    /**
     * List assets with cursor-based pagination.
     */
    public function listByCursor(?string $cursor = null, int $pageSize = 10, ?string $sortOrder = 'asc', ?string $sortBy = null): Response
    {
        return $this->connector->send(new ListAssetsByCursorRequest($cursor, $pageSize, $sortOrder, $sortBy));
    }

    /**
     * Retrieve a single asset by its VIPR ID.
     */
    public function get(string $silkId): Response
    {
        return $this->connector->send(new GetAssetRequest($silkId));
    }

    /**
     * Search assets with flexible filtering capabilities.
     *
     * @param  array<int, mixed>  $filters
     */
    public function search(array $filters = [], ?string $cursor = null, int $pageSize = 10, ?string $sortOrder = 'asc'): Response
    {
        return $this->connector->send(new SearchAssetsRequest($filters, $cursor, $pageSize, $sortOrder));
    }

    /**
     * Retrieve field attributes and their counts for assets.
     */
    public function fields(string $fieldName, ?string $cursor = null, int $pageSize = 10, ?string $sortOrder = 'asc', ?string $sortBy = 'value'): Response
    {
        return $this->connector->send(new GetFieldAttributesRequest($fieldName, $cursor, $pageSize, $sortOrder, $sortBy));
    }
}
