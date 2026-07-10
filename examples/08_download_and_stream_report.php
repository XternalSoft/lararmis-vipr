<?php

/** @var LararmisVipr $vipr */
$vipr = require_once __DIR__.'/bootstrap.php';

use Xternalsoft\LararmisVipr\LararmisVipr;
use Xternalsoft\LararmisVipr\Support\ReportDownloader;
use Xternalsoft\LararmisVipr\Support\ReportReader;

// Define a test scheduled custom report ID (using their "Most dangerous finding" ID)
$scheduledReportId = '6a4fb3ba5c3d100c5ee61667';

echo "⬇️  1. Fetching the latest ready run for report ID: $scheduledReportId...\n";
$latestRun = $vipr->reports()->latestReadyRun($scheduledReportId);

if (! $latestRun) {
    echo "❌ No ready custom report execution run found.\n";
    exit(1);
}

echo "✅ Found execution ID: {$latestRun->id} with format: {$latestRun->type}\n";

$tempFile = __DIR__.'/temp_report.'.($latestRun->type === 'CSV' ? 'csv.gz' : 'json.gz');

echo "⬇️  2. Downloading report archive to: $tempFile...\n";
try {
    ReportDownloader::download($latestRun, $tempFile);
    echo "✅ Download completed successfully!\n\n";

    echo "📖 3. Streaming and parsing the gzipped report file (first 5 records)...\n";

    // Choose the appropriate streaming reader based on report type (NDJSON or CSV)
    $collection = $latestRun->type === 'CSV'
        ? ReportReader::streamCsvGz($tempFile)
        : ReportReader::streamNdjsonGz($tempFile);

    // Limit to the first 5 records using standard Laravel LazyCollection methods
    $firstFive = $collection->take(5);

    foreach ($firstFive as $index => $record) {
        echo 'Record #'.($index + 1).":\n";
        echo json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n\n";
    }

} catch (Throwable $e) {
    echo '❌ An error occurred: '.$e->getMessage()."\n";
} finally {
    // Cleanup temporary file
    if (file_exists($tempFile)) {
        unlink($tempFile);
        echo "🧹 Temporary file deleted.\n";
    }
}
