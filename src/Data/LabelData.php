<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

final class LabelData
{
    public function __construct(
        public string $silkId,
        public ?string $silkCreated,
        public ?string $silkUpdated,
        public ?string $firstSeen,
        /** @var string[] */
        public array $labelTypes,
        public float $score,
        public ?string $color,
        public string $value,
        public ?string $description,
        /** @var string[] */
        public array $sources
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            silkId: $data['silk_id'],
            silkCreated: $data['silk_created'] ?? null,
            silkUpdated: $data['silk_updated'] ?? null,
            firstSeen: $data['first_seen'] ?? null,
            labelTypes: $data['label_types'] ?? [],
            score: (float) ($data['score'] ?? 0.0),
            color: $data['color'] ?? null,
            value: $data['value'] ?? '',
            description: $data['description'] ?? null,
            sources: $data['sources'] ?? []
        );
    }
}
