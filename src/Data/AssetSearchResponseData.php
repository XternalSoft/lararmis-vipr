<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class AssetSearchResponseData
{
    public function __construct(
        public ?string $nextCursor,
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
            nextCursor: $data['next_cursor'] ?? null,
            pageSize: (int) ($data['page_size'] ?? 10),
            total: (int) ($data['total'] ?? 0),
            assets: $assets
        );
    }
}
