<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Xternalsoft\LararmisVipr\Facades\LararmisVipr;
use Xternalsoft\LararmisVipr\LararmisVipr as MainClient;
use Xternalsoft\LararmisVipr\Requests\Auth\AuthenticateRequest;

test('it can resolve connector with base url and default headers', function () {
    $connector = LararmisVipr::connector();

    expect($connector->resolveBaseUrl())->toBe('https://silkapi.us1.app.silk.security');
});

test('it can authenticate automatically if no token is set but credentials exist', function () {
    config()->set('lararmis-vipr.token', null);
    config()->set('lararmis-vipr.client_id', 'my_client_id');
    config()->set('lararmis-vipr.client_secret', 'my_client_secret');

    $mockClient = new MockClient([
        AuthenticateRequest::class => MockResponse::make(['token' => 'dynamic_jwt_token'], 200),
    ]);

    $mainClient = new MainClient(
        baseUrl: 'https://silkapi.us1.app.silk.security',
        clientId: 'my_client_id',
        clientSecret: 'my_client_secret',
        token: null
    );

    $mainClient->withMockClient($mockClient);

    $connector = $mainClient->connector();

    // Authenticator should be resolved and attached
    expect($connector->getAuthenticator())->not->toBeNull();
});
