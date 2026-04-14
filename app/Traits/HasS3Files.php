<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait HasS3Files
{
    /**
     * Get temporary URL for S3 file
     * 
     * @param string|null $path File path in S3
     * @param int $minutes URL validity in minutes (default: 30)
     * @return string|null
     */
    protected function getS3TemporaryUrl(?string $path, int $minutes = 30): ?string
    {
        if (empty($path)) {
            return null;
        }

        try {
            return Storage::disk('s3')->temporaryUrl($path, now()->addMinutes($minutes));
        } catch (\Exception $e) {
            // Fallback to regular URL if temporary URL fails
            return Storage::disk('s3')->url($path);
        }
    }

    /**
     * Get temporary URLs for multiple S3 files (for arrays)
     * 
     * @param array|null $paths Array of file paths
     * @param int $minutes URL validity in minutes
     * @return array
     */
    protected function getS3TemporaryUrls(?array $paths, int $minutes = 30): array
    {
        if (empty($paths)) {
            return [];
        }

        return array_map(fn($path) => $this->getS3TemporaryUrl($path, $minutes), $paths);
    }
}
