<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    private function validatedTestimonial(Request $request): array
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', Rule::exists('events', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:1500'],
            'is_demo' => ['sometimes', 'boolean'],
        ]);

        $validated['is_demo'] = $request->boolean('is_demo');

        return $validated;
    }
}
