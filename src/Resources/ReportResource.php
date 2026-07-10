<?php

namespace Xternalsoft\LararmisVipr\Resources;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\CustomReportRunData;
use Xternalsoft\LararmisVipr\Requests\Reports\ExecuteReportRunRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\GenerateDataExportRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\GetCustomReportRunStatusRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\GetDataExportRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\ListCustomReportRunsRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\ListScheduledCustomReportsRequest;

class ReportResource extends BaseResource
{
    /**
     * Generate a new data export.
     */
    public function generate(string $reportType = 'export_assets', bool $overrideCache = false): Response
    {
        return $this->connector->send(new GenerateDataExportRequest($reportType, $overrideCache));
    }

    /**
     * Download or retrieve the data export.
     */
    public function get(string $reportId): Response
    {
        return $this->connector->send(new GetDataExportRequest($reportId));
    }

    /**
     * List runs for a scheduled custom report.
     */
    public function listCustomReportRuns(string $scheduledReportId): Response
    {
        return $this->connector->send(new ListCustomReportRunsRequest($scheduledReportId));
    }

    /**
     * Get the status of a specific custom report run.
     */
    public function getCustomReportRunStatus(string $reportId): Response
    {
        return $this->connector->send(new GetCustomReportRunStatusRequest($reportId));
    }

    /**
     * Execute a scheduled report run immediately.
     */
    public function executeCustomReportRun(string $scheduledReportId): Response
    {
        return $this->connector->send(new ExecuteReportRunRequest($scheduledReportId));
    }

    /**
     * List all scheduled custom reports.
     */
    public function listScheduledCustomReports(): Response
    {
        return $this->connector->send(new ListScheduledCustomReportsRequest);
    }

    /**
     * Get the latest finished (READY) run for a scheduled custom report.
     * This helper automatically retrieves the detailed run info including the download_url.
     */
    public function latestReadyRun(string $scheduledReportId): ?CustomReportRunData
    {
        $runsResponse = $this->listCustomReportRuns($scheduledReportId);
        if (! $runsResponse->successful()) {
            return null;
        }

        /** @var CustomReportRunData[] $runs */
        $runs = $runsResponse->dto();

        $latestReady = null;
        foreach ($runs as $run) {
            if ($run->status === 'READY') {
                $latestReady = $run;
                break;
            }
        }

        if (! $latestReady) {
            return null;
        }

        $statusResponse = $this->getCustomReportRunStatus($latestReady->id);
        if (! $statusResponse->successful()) {
            return null;
        }

        return $statusResponse->dto();
    }
}
