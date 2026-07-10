<?php

namespace Xternalsoft\LararmisVipr\Requests\Reports;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetDataExportRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $reportId
    ) {}

    public function resolveEndpoint(): string
    {
        return "/api/v1/reports/{$this->reportId}";
    }
}
