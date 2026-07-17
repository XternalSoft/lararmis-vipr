<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

final class PossibleOwnersData
{
    public function __construct(
        /** @var string[] */
        public array $securityOwner,
        /** @var string[] */
        public array $remediationOwner,
        /** @var string[] */
        public array $projectId
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            securityOwner: $data['security_owner'] ?? [],
            remediationOwner: $data['remediation_owner'] ?? [],
            projectId: $data['project_id'] ?? []
        );
    }
}
