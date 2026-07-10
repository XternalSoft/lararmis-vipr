<?php

namespace Xternalsoft\LararmisVipr\Requests\Reports;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;
use Xternalsoft\LararmisVipr\Data\ReportExportResponseData;

class GenerateDataExportRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $reportType = 'export_assets',
        protected bool $overrideCache = false
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/reports';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return [
            'report_type' => $this->reportType,
            'override_cache' => $this->overrideCache,
        ];
    }

    /**
     * Map the response to the ReportExportResponseData DTO.
     */
    public function createDtoFromResponse(Response $response): ReportExportResponseData
    {
        return ReportExportResponseData::fromResponse($response);
    }
}
