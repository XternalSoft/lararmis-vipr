<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Xternalsoft\LararmisVipr\Data\AssetData;
use Xternalsoft\LararmisVipr\Data\AssetListResponseData;
use Xternalsoft\LararmisVipr\Data\AssetSearchResponseData;
use Xternalsoft\LararmisVipr\Facades\LararmisVipr;
use Xternalsoft\LararmisVipr\Requests\Assets\GetAssetRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\GetFieldAttributesRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\ListAssetsByCursorRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\ListAssetsByOffsetRequest;
use Xternalsoft\LararmisVipr\Requests\Assets\SearchAssetsRequest;

test('it can list assets with offset pagination and cast to DTO', function () {
    $mockClient = new MockClient([
        ListAssetsByOffsetRequest::class => MockResponse::make([
            'page' => 1,
            'page_size' => 10,
            'total' => 125,
            'assets' => [
                [
                    'silk_id' => 'ast_123',
                    'silk_created' => '2026-07-09T23:46:32.619000Z',
                    'silk_updated' => '2026-07-09T23:46:32.619000Z',
                    'first_seen' => '2022-10-12T19:53:55Z',
                    'sources' => ['wiz'],
                    'asset_type' => 'cloud',
                    'labels' => [],
                    'is_active' => true,
                    'external_id' => 'ext_1',
                    'name' => 'K8s Ingress',
                    'resource_types' => ['Kubernetes'],
                    'account_id' => 'account_123',
                    'region' => 'us-east1',
                    'platform_name' => 'Azure',
                ],
            ],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::assets()->list(page: 1, pageSize: 10);
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(AssetListResponseData::class);
    expect($dto->page)->toBe(1);
    expect($dto->pageSize)->toBe(10);
    expect($dto->total)->toBe(125);
    expect($dto->assets)->toHaveCount(1);
    expect($dto->assets[0]->silkId)->toBe('ast_123');
    expect($dto->assets[0]->isActive)->toBeTrue();
});

test('it can list assets by cursor and cast to DTO', function () {
    $mockClient = new MockClient([
        ListAssetsByCursorRequest::class => MockResponse::make([
            'next_cursor' => 'cursor_abc_123',
            'page_size' => 10,
            'total' => 125,
            'assets' => [],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::assets()->listByCursor(cursor: 'some_cursor');
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(AssetSearchResponseData::class);
    expect($dto->nextCursor)->toBe('cursor_abc_123');
});

test('it can get single asset and cast to DTO', function () {
    $mockClient = new MockClient([
        GetAssetRequest::class => MockResponse::make([
            'silk_id' => 'ast_123',
            'silk_created' => '2026-07-09T23:46:32.619000Z',
            'silk_updated' => '2026-07-09T23:46:32.619000Z',
            'is_active' => true,
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::assets()->get('ast_123');
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(AssetData::class);
    expect($dto->silkId)->toBe('ast_123');
    expect($dto->isActive)->toBeTrue();
});

test('it can search assets and cast to DTO', function () {
    $mockClient = new MockClient([
        SearchAssetsRequest::class => MockResponse::make([
            'next_cursor' => 'cursor_123',
            'page_size' => 10,
            'total' => 1,
            'assets' => [
                [
                    'silk_id' => 'ast_search_1',
                    'silk_created' => '2026-07-09T23:46:32.619000Z',
                    'silk_updated' => '2026-07-09T23:46:32.619000Z',
                    'is_active' => true,
                ],
            ],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::assets()->search(filters: [['field' => 'is_active', 'value' => true]]);
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(AssetSearchResponseData::class);
    expect($dto->total)->toBe(1);
    expect($dto->assets[0]->silkId)->toBe('ast_search_1');
});

test('it can query field attributes and counts', function () {
    $mockClient = new MockClient([
        GetFieldAttributesRequest::class => MockResponse::make([
            'field_name' => 'source',
            'values' => [
                ['value' => 'wiz', 'count' => 5],
            ],
            'next_cursor' => null,
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::assets()->fields('source');
    expect($response->successful())->toBeTrue();
    expect($response->json('field_name'))->toBe('source');
});
