<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Xternalsoft\LararmisVipr\Data\AuthenticateResponseData;
use Xternalsoft\LararmisVipr\Facades\LararmisVipr;
use Xternalsoft\LararmisVipr\Requests\Auth\AuthenticateRequest;
use Xternalsoft\LararmisVipr\Requests\Auth\GetTokenInfoRequest;

test('it can authenticate and cast to AuthenticateResponseData DTO', function () {
    $mockClient = new MockClient([
        AuthenticateRequest::class => MockResponse::make([
            'token' => 'mock_jwt_token_123',
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::auth()->authenticate('my_client_id', 'my_client_secret');

    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(AuthenticateResponseData::class);
    expect($dto->token)->toBe('mock_jwt_token_123');
});

test('it can fetch token info', function () {
    $mockClient = new MockClient([
        GetTokenInfoRequest::class => MockResponse::make([
            'client_id' => 'test_client_id',
            'permissions' => ['admin'],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::auth()->tokenInfo();

    expect($response->successful())->toBeTrue();
    expect($response->json('client_id'))->toBe('test_client_id');
    expect($response->json('permissions'))->toBe(['admin']);
});
