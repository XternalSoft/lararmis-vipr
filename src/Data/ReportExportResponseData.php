<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Data;

use Saloon\Http\Response;

final class ReportExportResponseData
{
    public function __construct(
        public string $reportId
    ) {}

    public static function fromResponse(Response $response): self
    {
        $data = $response->json();

        return new self(
            reportId: $data['report_id'] ?? ''
        );
    }
}
