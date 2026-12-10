<?php

namespace Tests;

use App\Models\Book;
use App\Models\Role;
use App\Models\User;
use App\Services\DemoPdfGenerator;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('private');
        Storage::fake('public');
        $this->seed([RolePermissionSeeder::class, SettingSeeder::class]);
    }

    protected function admin(): User
    {
        return User::create(['role_id' => Role::idFor(Role::SUPER_ADMIN), 'name' => 'Admin', 'email' => 'admin' . Str::random(4) . '@test.id', 'password' => 'Secret#123', 'status' => 'active', 'email_verified_at' => now()]);
    }

    protected function member(array $attrs = []): User
    {
        return User::create($attrs + ['role_id' => Role::idFor(Role::MEMBER), 'name' => 'Member', 'email' => 'm' . Str::random(6) . '@test.id', 'password' => 'Secret#123', 'status' => 'active', 'email_verified_at' => now()]);
    }

    protected function pdfContent(): string
    {
        return (new DemoPdfGenerator())->make('Buku Uji', 'Penulis', ['Bab Satu', 'Bab Dua'], 2);
    }

    protected function pdfUpload(string $name = 'buku.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $this->pdfContent());
    }

    protected function book(array $attrs = []): Book
    {
        $path = 'books/' . Str::uuid() . '.pdf';
        Storage::disk('private')->put($path, $this->pdfContent());
        return Book::create($attrs + [
            'title' => 'Buku Uji ' . Str::random(4), 'slug' => 'buku-' . Str::lower(Str::random(8)), 'author' => 'Penulis',
            'file_path' => $path, 'file_size' => 1000, 'status' => 'published', 'availability' => 'available',
            'access_mode' => 'read_only', 'language' => 'Indonesia', 'preview_pages' => 2,
        ]);
    }
}
