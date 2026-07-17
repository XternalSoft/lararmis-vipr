<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class CustomReportRunData
{
    public function __construct(
        public string $id,
        public string $scheduledReportId,
        public string $name,
        public string $status,
        public string $type,
        public string $entity,
        public int $estimatedFileSizeBytes,
        public string $createdAt,
        public string $createdBy,
        public string $ranBy,
        public ?string $description,
        public ?string $downloadUrl = null
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            scheduledReportId: $data['scheduledReportId'] ?? '',
            name: $data['name'] ?? '',
            status: $data['status'] ?? '',
            type: $data['type'] ?? '',
            entity: $data['entity'] ?? '',
            estimatedFileSizeBytes: (int) ($data['estimatedFileSizeBytes'] ?? 0),
            createdAt: $data['created_at'] ?? '',
            createdBy: $data['created_by'] ?? '',
            ranBy: $data['ran_by'] ?? '',
            description: $data['description'] ?? null,
            downloadUrl: $data['download_url'] ?? null
        );
    }

    /**
     * Parse an array of custom report run items from the response.
     *
     * @return self[]
     */
    public static function fromResponse(Response $response): array
    {
        return array_map(
            fn (array $run) => self::fromArray($run),
            (array) $response->json()
        );
    }
}
