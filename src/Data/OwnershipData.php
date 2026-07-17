<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

final class OwnershipData
{
    public function __construct(
        public ?string $securityOwner,
        public ?string $remediationOwner,
        public ?string $projectId
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            securityOwner: $data['security_owner'] ?? null,
            remediationOwner: $data['remediation_owner'] ?? null,
            projectId: $data['project_id'] ?? null
        );
    }
}
