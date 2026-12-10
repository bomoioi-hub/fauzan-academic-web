<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view' => ['Melihat dashboard admin', 'dashboard'],
        'settings.manage' => ['Mengelola pengaturan website', 'settings'],
        'profile.manage' => ['Mengelola profil pemilik', 'profile'],
        'books.manage' => ['Mengelola e-book & kategori', 'books'],
        'blog.manage' => ['Mengelola blog', 'blog'],
        'publications.manage' => ['Mengelola publikasi & penelitian', 'publications'],
        'members.manage' => ['Mengelola anggota', 'members'],
        'messages.manage' => ['Mengelola pesan kontak', 'messages'],
        'audit.view' => ['Melihat audit log', 'security'],
        'backup.manage' => ['Backup & restore', 'security'],
        'books.read' => ['Membaca e-book', 'member'],
        'books.download' => ['Mengunduh e-book sesuai izin', 'member'],
        'favorites.manage' => ['Menyimpan buku favorit', 'member'],
    ];

    public function run(): void
    {
        foreach (self::PERMISSIONS as $code => [$name, $group]) {
            Permission::updateOrCreate(['code' => $code], ['name' => $name, 'group' => $group]);
        }

        $admin = Role::updateOrCreate(['code' => Role::SUPER_ADMIN], ['name' => 'Super Admin', 'description' => 'Akses penuh seluruh sistem']);
        $member = Role::updateOrCreate(['code' => Role::MEMBER], ['name' => 'Member', 'description' => 'Anggota pembaca e-book']);

        $admin->permissions()->sync(Permission::pluck('id'));
        $member->permissions()->sync(Permission::whereIn('code', ['books.read', 'books.download', 'favorites.manage'])->pluck('id'));
    }
}
