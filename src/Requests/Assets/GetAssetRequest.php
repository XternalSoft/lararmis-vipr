<?php

namespace Xternalsoft\LararmisVipr\Requests\Assets;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\AssetData;

class GetAssetRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $silkId
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/assets/'.urlencode($this->silkId);
    }

    /**
     * Map the response to the AssetData DTO.
     */
    public function createDtoFromResponse(Response $response): AssetData
    {
        return AssetData::fromArray($response->json());
    }
}
