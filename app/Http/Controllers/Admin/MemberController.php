<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $members = User::with('role')
            ->withCount(['readingHistories', 'downloadHistories', 'bookmarks'])
            ->when($request->query('role'), fn ($x, $r) => $x->whereHas('role', fn ($w) => $w->where('code', $r)))
            ->when($request->query('status'), fn ($x, $s) => $x->where('status', $s))
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.members.index', ['members' => $members, 'q' => $q]);
    }

    public function show(User $member)
    {
        return view('admin.members.show', [
            'member' => $member->load('role'),
            'reads' => $member->readingHistories()->with('book')->latest('last_read_at')->paginate(10, ['*'], 'reads'),
            'downloads' => $member->downloadHistories()->with('book')->latest('created_at')->paginate(10, ['*'], 'downloads'),
            'favorites' => $member->favoriteBooks()->get(),
            'granted' => $member->grantedBooks()->get(),
        ]);
    }

    public function edit(User $member)
    {
        return view('admin.members.edit', [
            'member' => $member,
            'roles' => Role::orderBy('name')->get(),
            'restrictedBooks' => Book::where('access_mode', 'restricted')->orderBy('title')->get(),
            'grantedIds' => $member->grantedBooks()->pluck('books.id')->all(),
        ]);
    }

    public function update(Request $request, User $member)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($member->id)],
            'institution' => ['nullable', 'string', 'max:191'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role_id' => ['required', 'exists:roles,id'],
            'status' => ['required', Rule::in(['active', 'blocked'])],
            'email_verified' => ['nullable', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'granted_books' => ['nullable', 'array'],
            'granted_books.*' => ['integer', 'exists:books,id'],
        ]);

        $this->guardSelf($request, $member, $data);

        $member->fill(collect($data)->only(['name', 'email', 'institution', 'phone', 'role_id', 'status'])->all());
        if ($request->boolean('email_verified') && ! $member->email_verified_at) {
            $member->email_verified_at = now();
        } elseif (! $request->boolean('email_verified')) {
            $member->email_verified_at = null;
        }
        if (! empty($data['password'])) {
            $member->password = Hash::make($data['password']);
        }
        $member->save();
        $member->grantedBooks()->sync(collect($data['granted_books'] ?? [])->mapWithKeys(fn ($id) => [$id => ['granted_at' => now()]])->all());

        AuditLogger::log('member.updated', 'Memperbarui data anggota: ' . $member->email, $member, ['status' => $member->status, 'role_id' => $member->role_id]);
        return redirect()->route('admin.members.show', $member)->with('success', 'Data anggota disimpan.');
    }

    public function toggleStatus(Request $request, User $member)
    {
        abort_if($member->id === $request->user()->id, 422, 'Anda tidak dapat memblokir akun sendiri.');
        $member->update(['status' => $member->status === 'active' ? 'blocked' : 'active']);
        AuditLogger::log($member->status === 'blocked' ? 'member.blocked' : 'member.activated', ($member->status === 'blocked' ? 'Memblokir ' : 'Mengaktifkan ') . $member->email, $member);
        return back()->with('success', $member->status === 'blocked' ? 'Anggota diblokir.' : 'Anggota diaktifkan kembali.');
    }

    public function destroy(Request $request, User $member)
    {
        abort_if($member->id === $request->user()->id, 422, 'Anda tidak dapat menghapus akun sendiri.');
        abort_if($member->isSuperAdmin() && User::whereHas('role', fn ($q) => $q->where('code', Role::SUPER_ADMIN))->count() <= 1, 422, 'Tidak dapat menghapus Super Admin terakhir.');
        $email = $member->email;
        // Soft delete + ganti email agar alamat dapat dipakai mendaftar lagi.
        $member->forceFill(['email' => 'deleted-' . $member->id . '-' . $email, 'status' => 'blocked'])->save();
        $member->delete();
        AuditLogger::log('member.deleted', 'Menghapus anggota: ' . $email, $member);
        return redirect()->route('admin.members.index')->with('success', 'Anggota dihapus.');
    }

    private function guardSelf(Request $request, User $member, array $data): void
    {
        if ($member->id === $request->user()->id) {
            abort_if($data['status'] !== 'active', 422, 'Anda tidak dapat memblokir akun sendiri.');
            abort_if((int) $data['role_id'] !== $member->role_id, 422, 'Anda tidak dapat mengubah peran akun sendiri.');
        }
    }
}
