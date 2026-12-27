<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesPortalImages
{
    protected function storeUploadedImage(?UploadedFile $file, string $directory): ?string
    {
        if (! $file) {
            return null;
        }

        $config = $this->supabaseStorageConfig();

        if ($config !== null) {
            $objectPath = trim($directory, '/').'/'.Str::uuid().'.'.$this->resolveExtension($file);
            $uploadUrl = $config['url'].'/storage/v1/object/'.$config['bucket'].'/'.$objectPath;
            $content = file_get_contents($file->getRealPath());

            if ($content === false) {
                return $file->store($directory, 'public');
            }

            $response = Http::timeout(20)
                ->withHeaders([
                    'Authorization' => 'Bearer '.$config['key'],
                    'apikey' => $config['key'],
                    'Content-Type' => $file->getMimeType() ?: 'application/octet-stream',
                    'x-upsert' => 'true',
                ])
                ->withBody($content, $file->getMimeType() ?: 'application/octet-stream')
                ->post($uploadUrl);

            if ($response->successful()) {
                return $config['url'].'/storage/v1/object/public/'.$config['bucket'].'/'.$objectPath;
            }

            Log::warning('Supabase Storage upload failed; falling back to public disk.', [
                'status' => $response->status(),
                'object' => $objectPath,
            ]);
        }

        return $file->store($directory, 'public');
    }

    protected function deleteStoredImage(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $trimmed = ltrim(trim($path), '/');

        // Keep placeholder and static seeded assets in public/images intact.
        if (
            Str::startsWith($trimmed, ['data:image/', 'images/'])
            || Str::contains($trimmed, 'placeholder.svg')
        ) {
            return;
        }

        $config = $this->supabaseStorageConfig();
        $publicPrefix = $config !== null
            ? $config['url'].'/storage/v1/object/public/'.$config['bucket'].'/'
            : null;

        if ($publicPrefix !== null && Str::startsWith($path, $publicPrefix)) {
            $objectPath = ltrim(Str::after($path, $publicPrefix), '/');

            if ($objectPath !== '') {
                $deleteUrl = $config['url'].'/storage/v1/object/'.$config['bucket'];
                $response = Http::timeout(15)
                    ->withHeaders([
                        'Authorization' => 'Bearer '.$config['key'],
                        'apikey' => $config['key'],
                    ])
                    ->delete($deleteUrl, [
                        'prefixes' => [$objectPath],
                    ]);

                if (! $response->successful()) {
                    Log::warning('Supabase Storage delete failed.', [
                        'status' => $response->status(),
                        'object' => $objectPath,
                    ]);
                }
            }

            return;
        }

        if (Str::startsWith($trimmed, ['http://', 'https://', '//'])) {
            return;
        }

        Storage::disk('public')->delete($trimmed);
    }

    /**
     * @return array{url: string, key: string, bucket: string}|null
     */
    private function supabaseStorageConfig(): ?array
    {
        $url = rtrim((string) env('SUPABASE_URL', ''), '/');
        $key = (string) env('SUPABASE_SERVICE_ROLE_KEY', '');
        $bucket = trim((string) env('SUPABASE_STORAGE_BUCKET', ''), '/');

        if ($url === '' || $key === '' || $bucket === '') {
            return null;
        }

        return [
            'url' => $url,
            'key' => $key,
            'bucket' => $bucket,
        ];
    }

    private function resolveExtension(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');

        return preg_replace('/[^a-z0-9]/', '', $ext) ?: 'jpg';
    }
}