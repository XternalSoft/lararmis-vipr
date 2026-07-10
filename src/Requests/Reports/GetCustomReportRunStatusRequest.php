<?php

namespace Xternalsoft\LararmisVipr\Requests\Reports;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\CustomReportRunData;

class GetCustomReportRunStatusRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $reportId
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/custom_reports/custom_reports/'.urlencode($this->reportId);
    }

    /**
     * Map the response to the CustomReportRunData DTO (which includes downloadUrl).
     */
    public function createDtoFromResponse(Response $response): CustomReportRunData
    {
        return CustomReportRunData::fromArray($response->json());
    }
}
