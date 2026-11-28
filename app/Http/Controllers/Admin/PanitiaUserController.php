<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PanitiaUserController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'username' => mb_strtolower(trim((string) $request->input('username', ''))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash:ascii', Rule::unique('users', 'username')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $panitia = (new User)->forceFill([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => null,
            'password' => $validated['password'],
            'role' => 'panitia',
        ]);
        $panitia->save();

        return redirect()->route('admin.index')->with('status', 'Akun panitia berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isPanitia(), 404);

        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'username' => mb_strtolower(trim((string) $request->input('username', ''))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash:ascii', Rule::unique('users', 'username')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('admin.index')->with('status', 'Akun panitia berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->isPanitia(), 404);

        $user->delete();

        return redirect()->route('admin.index')->with('status', 'Akun panitia berhasil dihapus.');
    }
}
