<?php

namespace Tests\Feature\Master;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** Base class: seeded data, logged in as the admin, uploaded test images are cleaned up. */
abstract class MasterTestCase extends TestCase
{
    use RefreshDatabase;

    /** @var list<string> */
    private array $uploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('username', 'admin')->first(), 'sanctum');
    }

    protected function tearDown(): void
    {
        foreach ($this->uploads as $path) {
            File::delete($path);
        }
        parent::tearDown();
    }

    /** Remembers an uploaded image name so the file is removed after the test. */
    protected function track(string $folder, ?string $name): void
    {
        if ($name) {
            $this->uploads[] = public_path("images/{$folder}/{$name}");
        }
    }

    /** A real 1x1 PNG. It does not need the GD extension, so it works on every laptop. */
    protected function photo(string $name = 'photo.png'): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $png);
    }
}
