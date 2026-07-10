<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class AssetListResponseData
{
    public function __construct(
        public int $page,
        public int $pageSize,
        public int $total,
        /** @var AssetData[] */
        public array $assets
    ) {}

    public static function fromResponse(Response $response): self
    {
        $data = $response->json();

        $assets = array_map(
            fn (array $asset) => AssetData::fromArray($asset),
            $data['assets'] ?? []
        );

        return new self(
            page: (int) ($data['page'] ?? 1),
            pageSize: (int) ($data['page_size'] ?? 10),
            total: (int) ($data['total'] ?? 0),
            assets: $assets
        );
    }
}
