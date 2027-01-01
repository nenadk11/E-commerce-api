<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brands;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use RuntimeException;

class BrandsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $search = $request->input('search');

        $brands = Brands::query()
            ->when($search, function ($query, $search): void {
                $query->where('name', 'ilike', "%{$search}%");
            })
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return Inertia::render('admin/Brands/Index', [
            'brands' => $brands,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('admin/Brands/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:brands,slug'],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');

            $path = 'brands/'.$file->hashName();

            $stream = fopen($file->getPathname(), 'r');

            if ($stream === false) {
                throw new RuntimeException('Unable to open uploaded file.');
            }

            try {
                $saved = Storage::disk('public')->put($path, $stream);

                if (! $saved) {
                    throw new RuntimeException('Unable to save uploaded file.');
                }
            } finally {
                fclose($stream);
            }

            $validated['logo_path'] = $path;
        }

        Brands::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'logo_path' => $validated['logo_path'] ?? null,
        ]);

        return to_route('admin.brands.index')
            ->with('success', 'Brand created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brands $brand)
    {
        return Inertia::render('admin/Brands/Edit', [
            'brand' => $brand,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brands $brand)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'slug')->ignore($brand->id),
            ],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        // Handle logo upload and deletion of old logo if exists
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');

            $path = 'brands/'.$file->hashName();

            $stream = fopen($file->getPathname(), 'r');

            if ($stream === false) {
                throw new RuntimeException('Unable to open uploaded file.');
            }

            try {
                $saved = Storage::disk('public')->put($path, $stream);

                if (! $saved) {
                    throw new RuntimeException('Unable to save uploaded file.');
                }
            } finally {
                fclose($stream);
            }

            if ($brand->logo_path) {
                Storage::disk('public')->delete($brand->logo_path);
            }

            $validated['logo_path'] = $path;
        }

        unset($validated['logo']);

        $brand->update($validated);

        return to_route('admin.brands.index')
            ->with('success', 'Brand updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brands $brand)
    {
        if ($brand->logo_path) {
            Storage::disk('public')->delete($brand->logo_path);
        }

        $brand->delete();

        return to_route('admin.brands.index')
            ->with('success', 'Brand deleted successfully.');

    }
}
