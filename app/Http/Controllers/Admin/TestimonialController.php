<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Testimonial::create($this->validatedTestimonial($request));

        return redirect()->route('admin.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->validatedTestimonial($request));

        return redirect()->route('admin.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.index')->with('status', 'Testimoni berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'testimonial_ids' => ['required', 'array', 'min:1'],
            'testimonial_ids.*' => ['required', 'integer', 'distinct', 'exists:testimonials,id'],
        ]);

        $deletedCount = Testimonial::query()->whereIn('id', $validated['testimonial_ids'])->delete();

        return redirect()->route('admin.index')
            ->with('status', "{$deletedCount} testimoni berhasil dihapus.");
    }

    private function validatedTestimonial(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:1500'],
            'is_demo' => ['sometimes', 'boolean'],
        ]);

        $validated['is_demo'] = $request->boolean('is_demo');

        return $validated;
    }
}
