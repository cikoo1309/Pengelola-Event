<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_ids' => ['required', 'array', 'min:1'],
            'registration_ids.*' => ['required', 'integer', 'distinct', 'exists:registrations,id'],
        ]);

        $deletedCount = Registration::query()
            ->whereIn('id', $validated['registration_ids'])
            ->delete();

        return redirect()->route('admin.index')
            ->with('status', "{$deletedCount} pendaftaran peserta berhasil dihapus permanen.");
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        return redirect()->route('admin.index')->with('status', 'Pendaftaran peserta beserta tiket, absensi, dan surveinya dihapus permanen.');
    }
}
