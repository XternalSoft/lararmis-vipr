<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Support;

use GuzzleHttp\Client;
use RuntimeException;
use Xternalsoft\LararmisVipr\Data\CustomReportRunData;

class ReportDownloader
{
    protected static ?Client $client = null;

    /**
     * Override the Guzzle Client used for downloads (useful for testing).
     */
    public static function setClient(Client $client): void
    {
        self::$client = $client;
    }

    /**
     * Downloads a report file from a CustomReportRunData directly to the local disk.
     * Uses streaming to avoid loading large files into memory.
     *
     * @param  CustomReportRunData  $run  The report run containing the downloadUrl
     * @param  string  $destinationPath  The absolute path where the file should be saved
     * @return bool True if successful
     *
     * @throws RuntimeException If download URL is missing or download fails
     */
    public static function download(CustomReportRunData $run, string $destinationPath): bool
    {
        if (empty($run->downloadUrl)) {
            throw new RuntimeException("Cannot download report: The run '{$run->id}' does not have a downloadUrl. Ensure the status is READY.");
        }

        return self::downloadFromUrl($run->downloadUrl, $destinationPath);
    }

    /**
     * Downloads a file from any URL directly to the local disk using streams.
     *
     * @param  string  $url  The presigned S3 URL or any direct link
     * @param  string  $destinationPath  The absolute path where the file should be saved
     *
     * @throws RuntimeException
     */
    public static function downloadFromUrl(string $url, string $destinationPath): bool
    {
        // Ensure directory exists
        $dir = dirname($destinationPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $client = self::$client ?? new Client([
            'timeout' => 300, // 5 minutes timeout for large files
            'stream' => true,
        ]);

        try {
            $response = $client->get($url, ['sink' => $destinationPath]);

            return $response->getStatusCode() === 200;
        } catch (\Throwable $e) {
            throw new RuntimeException('Failed to download the report: '.$e->getMessage(), 0, $e);
        }
    }
}
