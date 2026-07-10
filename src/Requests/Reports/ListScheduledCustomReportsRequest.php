<?php

namespace Xternalsoft\LararmisVipr\Requests\Reports;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\CustomReportData;

class ListScheduledCustomReportsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/v1/custom_reports/custom_reports';
    }

    /**
     * Map the response to an array of CustomReportData DTOs.
     *
     * @return CustomReportData[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return CustomReportData::fromResponse($response);
    }
}
