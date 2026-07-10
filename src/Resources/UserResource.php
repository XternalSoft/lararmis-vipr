<?php

namespace Xternalsoft\LararmisVipr\Resources;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Requests\Users\CreateUserRequest;
use Xternalsoft\LararmisVipr\Requests\Users\DeleteUserRequest;
use Xternalsoft\LararmisVipr\Requests\Users\GetUserRequest;
use Xternalsoft\LararmisVipr\Requests\Users\ListUsersByCursorRequest;
use Xternalsoft\LararmisVipr\Requests\Users\ListUsersByOffsetRequest;
use Xternalsoft\LararmisVipr\Requests\Users\UpdateUserRequest;

class UserResource extends BaseResource
{
    /**
     * List all users with offset-based pagination.
     */
    public function list(int $page = 1, int $pageSize = 10, ?string $sortOrder = 'asc', ?string $sortBy = null): Response
    {
        return $this->connector->send(new ListUsersByOffsetRequest($page, $pageSize, $sortOrder, $sortBy));
    }

    /**
     * List all users with cursor-based pagination.
     */
    public function listByCursor(?string $cursor = null, int $pageSize = 10, ?string $sortOrder = 'asc', ?string $sortBy = null): Response
    {
        return $this->connector->send(new ListUsersByCursorRequest($cursor, $pageSize, $sortOrder, $sortBy));
    }

    /**
     * Create a new user.
     */
    public function create(string $emailAddress, ?string $displayName = null, ?string $permissions = 'user'): Response
    {
        return $this->connector->send(new CreateUserRequest($emailAddress, $displayName, $permissions));
    }

    /**
     * Retrieve a user by email address.
     */
    public function get(string $emailAddress): Response
    {
        return $this->connector->send(new GetUserRequest($emailAddress));
    }

    /**
     * Update an existing user.
     */
    public function update(string $emailAddress, ?string $displayName = null, ?string $permissions = null): Response
    {
        return $this->connector->send(new UpdateUserRequest($emailAddress, $displayName, $permissions));
    }

    /**
     * Delete an existing user.
     */
    public function delete(string $emailAddress): Response
    {
        return $this->connector->send(new DeleteUserRequest($emailAddress));
    }
}
