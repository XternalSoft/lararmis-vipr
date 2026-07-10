<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class JobStatusData
{
    public function __construct(
        public string $jobId,
        public string $status,
        /** @var array<string, mixed>|null */
        public ?array $result
    ) {}

    public static function fromResponse(Response $response): self
    {
        $data = $response->json();

        return new self(
            jobId: $data['job_id'] ?? $data['id'] ?? '',
            status: $data['status'] ?? '',
            result: $data['result'] ?? null
        );
    }
}
