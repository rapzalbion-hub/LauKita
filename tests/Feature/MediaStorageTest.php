<?php

namespace Tests\Feature;

use App\Services\MediaStorage;
use BladeUI\Icons\BladeIconsServiceProvider;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class MediaStorageTest extends TestCase
{
    public function test_local_public_disk_fallback_works_when_supabase_is_not_configured(): void
    {
        Storage::fake('public');
        config([
            'filesystems.supabase.url' => '',
            'filesystems.supabase.service_role_key' => '',
            'filesystems.supabase.bucket' => 'laukita-media',
        ]);

        $this->assertFalse(MediaStorage::isSupabaseEnabled());

        $file = UploadedFile::fake()->image('bukti-dp.png');
        $path = MediaStorage::store($file, 'payments');

        $this->assertStringStartsWith('payments/', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertTrue(MediaStorage::exists($path));
        $this->assertStringContainsString('/storage/' . $path, (string) MediaStorage::url($path));

        MediaStorage::delete($path);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_supabase_storage_uploads_generates_public_url_and_deletes_via_http(): void
    {
        config([
            'filesystems.supabase.url' => 'https://demo.supabase.co',
            'filesystems.supabase.service_role_key' => 'secret-service-role-key',
            'filesystems.supabase.bucket' => 'laukita-media',
        ]);

        $this->assertTrue(MediaStorage::isSupabaseEnabled());

        Http::fake([
            'https://demo.supabase.co/storage/v1/object/laukita-media/*' => Http::response(['Key' => 'laukita-media/payments/ok.png'], 200),
        ]);

        $file = UploadedFile::fake()->image('bukti-supabase.png');
        $path = MediaStorage::store($file, 'payments');

        $this->assertStringStartsWith('payments/', $path);
        $this->assertSame(
            'https://demo.supabase.co/storage/v1/object/public/laukita-media/' . $path,
            MediaStorage::url($path)
        );
        $this->assertTrue(MediaStorage::exists($path));

        Http::assertSent(function (Request $request) use ($path) {
            return $request->method() === 'POST'
                && $request->url() === 'https://demo.supabase.co/storage/v1/object/laukita-media/' . $path
                && $request->hasHeader('Authorization', 'Bearer secret-service-role-key')
                && $request->hasHeader('apikey', 'secret-service-role-key')
                && $request->hasHeader('x-upsert', 'true');
        });

        MediaStorage::delete($path);

        Http::assertSent(function (Request $request) use ($path) {
            return $request->method() === 'DELETE'
                && $request->url() === 'https://demo.supabase.co/storage/v1/object/laukita-media/' . $path
                && $request->hasHeader('Authorization', 'Bearer secret-service-role-key');
        });
    }

    public function test_supabase_storage_with_sb_secret_key_sends_apikey_and_bearer_header(): void
    {
        config([
            'filesystems.supabase.url' => 'https://demo.supabase.co',
            'filesystems.supabase.service_role_key' => 'sb_secret_test_key_123',
            'filesystems.supabase.bucket' => 'laukita-media',
        ]);

        Http::fake([
            'https://demo.supabase.co/storage/v1/object/laukita-media/*' => Http::response(['Key' => 'laukita-media/settings/qris/ok.png'], 200),
        ]);

        $path = MediaStorage::store(UploadedFile::fake()->image('qris.png'), 'settings/qris');

        Http::assertSent(function (Request $request) use ($path) {
            return $request->method() === 'POST'
                && $request->url() === 'https://demo.supabase.co/storage/v1/object/laukita-media/' . $path
                && $request->hasHeader('apikey', 'sb_secret_test_key_123')
                && $request->hasHeader('Authorization', 'Bearer sb_secret_test_key_123')
                && $request->hasHeader('x-upsert', 'true');
        });
    }

    public function test_supabase_upload_failure_throws_validation_exception(): void
    {
        config([
            'filesystems.supabase.url' => 'https://demo.supabase.co',
            'filesystems.supabase.service_role_key' => 'bad-key',
            'filesystems.supabase.bucket' => 'laukita-media',
        ]);

        Http::fake([
            'https://demo.supabase.co/storage/v1/object/laukita-media/*' => Http::response(['error' => 'Unauthorized'], 403),
        ]);

        $this->expectException(ValidationException::class);

        MediaStorage::store(UploadedFile::fake()->image('gagal.png'), 'payments');
    }

    public function test_custom_x_icon_component_is_not_overridden_by_blade_icons_package(): void
    {
        $this->assertNull(config('blade-icons.components.default'));

        $this->app->register(BladeIconsServiceProvider::class);

        $html = Blade::render('<x-icon name="arrow-right" class="h-4 w-4" />');

        $this->assertStringContainsString('<svg', $html);
        $this->assertStringContainsString('M5 12h14', $html);
    }
}
