<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaStorage
{
    public static function isSupabaseEnabled(): bool
    {
        return trim((string) config('filesystems.supabase.url', '')) !== ''
            && trim((string) config('filesystems.supabase.service_role_key', '')) !== ''
            && trim((string) config('filesystems.supabase.bucket', '')) !== '';
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        if (! self::isSupabaseEnabled()) {
            return $file->store($directory, 'public');
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $relativePath = trim($directory, '/') . '/' . Str::uuid() . '.' . $extension;
        $contents = file_get_contents($file->getRealPath());
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';

        return self::put($relativePath, (string) $contents, $mimeType);
    }

    public static function put(string $relativePath, string $contents, string $mimeType = 'application/octet-stream'): string
    {
        $cleanPath = ltrim($relativePath, '/');

        if (! self::isSupabaseEnabled()) {
            Storage::disk('public')->put($cleanPath, $contents);

            return $cleanPath;
        }

        $baseUrl = rtrim(trim((string) config('filesystems.supabase.url')), '/');
        $key = trim((string) config('filesystems.supabase.service_role_key'));
        $bucket = trim((string) config('filesystems.supabase.bucket'), " \t\n\r\0\x0B/");

        $response = Http::timeout(20)
            ->withHeaders(self::supabaseHeaders($key, ['x-upsert' => 'true']))
            ->withBody($contents, $mimeType)
            ->post("{$baseUrl}/storage/v1/object/{$bucket}/{$cleanPath}");

        if (! $response->successful()) {
            $detail = trim((string) ($response->json('message') ?? $response->json('error') ?? ''));

            if (env('VERCEL')) {
                error_log('LAUKITA_STORAGE_ERROR: HTTP ' . $response->status() . ' | ' . $response->body());
            }

            $suffix = $detail !== ''
                ? ' (HTTP ' . $response->status() . ': ' . Str::limit($detail, 140) . ')'
                : ' (HTTP ' . $response->status() . ')';

            throw ValidationException::withMessages([
                'file' => 'Gagal mengunggah file ke penyimpanan cloud' . $suffix . '. Silakan coba lagi.',
            ]);
        }

        return $cleanPath;
    }

    public static function delete(?string $path): void
    {
        if (! filled($path)) {
            return;
        }

        $cleanPath = ltrim((string) $path, '/');

        if (! self::isSupabaseEnabled()) {
            Storage::disk('public')->delete($cleanPath);

            return;
        }

        $baseUrl = rtrim(trim((string) config('filesystems.supabase.url')), '/');
        $key = trim((string) config('filesystems.supabase.service_role_key'));
        $bucket = trim((string) config('filesystems.supabase.bucket'), " \t\n\r\0\x0B/");

        Http::timeout(10)
            ->withHeaders(self::supabaseHeaders($key))
            ->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$cleanPath}");
    }

    private static function supabaseHeaders(string $key, array $extra = []): array
    {
        $headers = array_merge([
            'apikey' => $key,
            'User-Agent' => 'LauKita-Server/1.0',
        ], $extra);

        if (! str_starts_with($key, 'sb_')) {
            $headers['Authorization'] = 'Bearer ' . $key;
        }

        return $headers;
    }

    public static function exists(?string $path): bool
    {
        if (! filled($path)) {
            return false;
        }

        $trimmed = trim((string) $path);
        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return true;
        }

        $cleanPath = ltrim($trimmed, '/');
        if (str_starts_with($cleanPath, 'images/') && is_file(public_path($cleanPath))) {
            return true;
        }

        if (self::isSupabaseEnabled()) {
            return true;
        }

        return Storage::disk('public')->exists($cleanPath) || is_file(public_path('storage/' . $cleanPath));
    }

    public static function url(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        $trimmed = trim((string) $path);
        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        $cleanPath = ltrim($trimmed, '/');
        if (str_starts_with($cleanPath, 'images/') && is_file(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        if (self::isSupabaseEnabled()) {
            $baseUrl = rtrim((string) config('filesystems.supabase.url'), '/');
            $bucket = trim((string) config('filesystems.supabase.bucket'), '/');

            return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$cleanPath}";
        }

        return Storage::disk('public')->url($cleanPath);
    }
}
