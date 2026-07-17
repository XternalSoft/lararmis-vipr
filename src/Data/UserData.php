<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

final class UserData
{
    public function __construct(
        public string $emailAddress,
        public string $displayName,
        public bool $active,
        public ?string $inviterUserEmail,
        public ?string $lastLoginDate,
        public ?string $lastActivityDate,
        public string $permissions
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            emailAddress: $data['email_address'] ?? '',
            displayName: $data['display_name'] ?? '',
            active: (bool) ($data['active'] ?? false),
            inviterUserEmail: $data['inviter_user_email'] ?? null,
            lastLoginDate: $data['last_login_date'] ?? null,
            lastActivityDate: $data['last_activity_date'] ?? null,
            permissions: $data['permissions'] ?? 'user'
        );
    }
}
