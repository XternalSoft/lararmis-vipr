<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

final class IgnoredInfoData
{
    public function __construct(
        public bool $ignored,
        public ?string $assignedBy,
        public ?string $assignmentType,
        public ?string $details,
        /** @var string[] */
        public array $assigners
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            ignored: (bool) ($data['ignored'] ?? false),
            assignedBy: $data['assigned_by'] ?? null,
            assignmentType: $data['assignment_type'] ?? null,
            details: $data['details'] ?? null,
            assigners: $data['assigners'] ?? []
        );
    }
}
