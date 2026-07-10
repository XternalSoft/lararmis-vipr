<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class UserListResponseData
{
    public function __construct(
        public int $page,
        public int $pageSize,
        public int $total,
        /** @var UserData[] */
        public array $users
    ) {}

    public static function fromResponse(Response $response): self
    {
        $data = $response->json();

        $users = array_map(
            fn (array $user) => UserData::fromArray($user),
            $data['users'] ?? []
        );

        return new self(
            page: (int) ($data['page'] ?? 1),
            pageSize: (int) ($data['page_size'] ?? 10),
            total: (int) ($data['total'] ?? 0),
            users: $users
        );
    }
}
