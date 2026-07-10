<?php

declare(strict_types=1);

namespace Xternalsoft\LararmisVipr\Support;

use Illuminate\Support\LazyCollection;
use RuntimeException;

class ReportReader
{
    /**
     * Streams and parses a gzipped NDJSON (.json.gz / .ndjson.gz) file line-by-line.
     * Uses Laravel LazyCollection to keep memory footprint close to zero.
     *
     * @param string $filePath Absolute path to the gzipped NDJSON file
     * @return LazyCollection<int, array<string, mixed>>
     */
    public static function streamNdjsonGz(string $filePath): LazyCollection
    {
        return LazyCollection::make(function () use ($filePath) {
            if (!file_exists($filePath)) {
                throw new RuntimeException("Report file not found: {$filePath}");
            }

            $handle = @gzopen($filePath, 'r');
            if ($handle === false) {
                throw new RuntimeException("Failed to open gzipped report file: {$filePath}");
            }

            try {
                while (($line = gzgets($handle)) !== false) {
                    $trimmed = trim($line);
                    if ($trimmed === '') {
                        continue;
                    }

                    $decoded = json_decode($trimmed, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        yield $decoded;
                    }
                }
            } finally {
                gzclose($handle);
            }
        });
    }

    /**
     * Streams and parses a gzipped CSV (.csv.gz) file line-by-line.
     * Uses the first row as keys (headers) and yields associative arrays.
     *
     * @param string $filePath Absolute path to the gzipped CSV file
     * @param string $delimiter CSV delimiter character
     * @return LazyCollection<int, array<string, mixed>>
     */
    public static function streamCsvGz(string $filePath, string $delimiter = ','): LazyCollection
    {
        return LazyCollection::make(function () use ($filePath, $delimiter) {
            if (!file_exists($filePath)) {
                throw new RuntimeException("Report file not found: {$filePath}");
            }

            $handle = @gzopen($filePath, 'r');
            if ($handle === false) {
                throw new RuntimeException("Failed to open gzipped report file: {$filePath}");
            }

            try {
                // Read headers first
                $headerLine = gzgets($handle);
                if ($headerLine === false) {
                    return;
                }

                // Cast headers explicitly to string array to satisfy strict type requirements
                $headers = array_map(
                    fn($header) => (string) $header,
                    str_getcsv($headerLine, $delimiter)
                );

                while (($line = gzgets($handle)) !== false) {
                    $trimmed = trim($line);
                    if ($trimmed === '') {
                        continue;
                    }

                    $row = str_getcsv($trimmed, $delimiter);
                    
                    // If row has different size than headers, pad or truncate
                    if (count($row) !== count($headers)) {
                        $row = array_slice(array_pad($row, count($headers), null), 0, count($headers));
                    }

                    yield array_combine($headers, $row);
                }
            } finally {
                gzclose($handle);
            }
        });
    }
}
