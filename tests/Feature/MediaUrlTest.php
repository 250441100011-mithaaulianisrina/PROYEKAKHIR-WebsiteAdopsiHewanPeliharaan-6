<?php

namespace Tests\Feature;

use App\Support\MediaUrl;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaUrlTest extends TestCase
{
    public function test_public_media_disk_is_used_without_resolving_supabase_storage(): void
    {
        config(['filesystems.media_disk' => 'public']);
        Storage::fake('public');
        Storage::disk('public')->put('animals/cat.jpg', 'image');

        $this->assertSame(
            asset('storage/animals/cat.jpg'),
            MediaUrl::animal('animals/cat.jpg')
        );
        $this->assertSame(
            asset('images/category-dog.jpg'),
            MediaUrl::animal('animals/missing.jpg')
        );
    }
}
