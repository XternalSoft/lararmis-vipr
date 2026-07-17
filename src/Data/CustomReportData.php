<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class CustomReportData
{
    public function __construct(
        public string $id,
        public string $name,
        public string $createdAt,
        public string $createdBy,
        public ?string $description,
        public string $entity,
        public string $type
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? '',
            name: $data['name'] ?? '',
            createdAt: $data['created_at'] ?? '',
            createdBy: $data['created_by'] ?? '',
            description: $data['description'] ?? null,
            entity: $data['entity'] ?? '',
            type: $data['type'] ?? ''
        );
    }

    /**
     * Parse an array of custom report items from the response.
     *
     * @return self[]
     */
    public static function fromResponse(Response $response): array
    {
        return array_map(
            fn (array $report) => self::fromArray($report),
            (array) $response->json()
        );
    }
}
