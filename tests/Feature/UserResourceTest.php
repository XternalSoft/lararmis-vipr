<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Xternalsoft\LararmisVipr\Data\UserData;
use Xternalsoft\LararmisVipr\Data\UserListResponseData;
use Xternalsoft\LararmisVipr\Facades\LararmisVipr;
use Xternalsoft\LararmisVipr\Requests\Users\CreateUserRequest;
use Xternalsoft\LararmisVipr\Requests\Users\DeleteUserRequest;
use Xternalsoft\LararmisVipr\Requests\Users\GetUserRequest;
use Xternalsoft\LararmisVipr\Requests\Users\ListUsersByCursorRequest;
use Xternalsoft\LararmisVipr\Requests\Users\ListUsersByOffsetRequest;
use Xternalsoft\LararmisVipr\Requests\Users\UpdateUserRequest;

test('it can list users and cast to DTO', function () {
    $mockClient = new MockClient([
        ListUsersByOffsetRequest::class => MockResponse::make([
            'page' => 1,
            'page_size' => 10,
            'total' => 2,
            'users' => [
                [
                    'email_address' => 'user_1@example.com',
                    'display_name' => 'User One',
                    'active' => true,
                    'inviter_user_email' => 'greg@example.com',
                    'permissions' => 'user',
                ],
                [
                    'email_address' => 'user_2@example.com',
                    'display_name' => 'User Two',
                    'active' => true,
                    'inviter_user_email' => 'greg@example.com',
                    'permissions' => 'admin',
                ],
            ],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::users()->list(page: 1, pageSize: 10);
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(UserListResponseData::class);
    expect($dto->total)->toBe(2);
    expect($dto->users[0]->emailAddress)->toBe('user_1@example.com');
    expect($dto->users[0]->active)->toBeTrue();
    expect($dto->users[1]->permissions)->toBe('admin');
});

test('it can list users by cursor', function () {
    $mockClient = new MockClient([
        ListUsersByCursorRequest::class => MockResponse::make([
            'next_cursor' => 'cursor_user_abc',
            'users' => [
                [
                    'email_address' => 'user_1@example.com',
                    'display_name' => 'User One',
                    'active' => true,
                    'permissions' => 'user',
                ],
            ],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::users()->listByCursor(cursor: 'some_cursor');
    expect($response->successful())->toBeTrue();
    expect($response->json('next_cursor'))->toBe('cursor_user_abc');
    expect($response->json('users'))->toHaveCount(1);
});

test('it can create user and cast to DTO', function () {
    $mockClient = new MockClient([
        CreateUserRequest::class => MockResponse::make([
            'email_address' => 'new_user@example.com',
            'display_name' => 'New User',
            'active' => true,
            'permissions' => 'user',
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::users()->create('new_user@example.com', 'New User');
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(UserData::class);
    expect($dto->emailAddress)->toBe('new_user@example.com');
    expect($dto->permissions)->toBe('user');
});

test('it can get single user and cast to DTO', function () {
    $mockClient = new MockClient([
        GetUserRequest::class => MockResponse::make([
            'email_address' => 'get_user@example.com',
            'display_name' => 'Get User',
            'active' => true,
            'permissions' => 'admin',
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::users()->get('get_user@example.com');
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(UserData::class);
    expect($dto->emailAddress)->toBe('get_user@example.com');
    expect($dto->permissions)->toBe('admin');
});

test('it can update user', function () {
    $mockClient = new MockClient([
        UpdateUserRequest::class => MockResponse::make('', 204),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::users()->update('update_user@example.com', 'Updated Name');
    expect($response->successful())->toBeTrue();
    expect($response->status())->toBe(204);
});

test('it can delete user', function () {
    $mockClient = new MockClient([
        DeleteUserRequest::class => MockResponse::make('', 204),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::users()->delete('delete_user@example.com');
    expect($response->successful())->toBeTrue();
    expect($response->status())->toBe(204);
});
