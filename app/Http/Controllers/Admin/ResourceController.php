<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResourceRequest;
use App\Http\Requests\UpdateResourceRequest;
use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Resource::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('location', 'like', '%' . $request->search . '%')
                ->orWhere('sport_type', 'like', '%' . $request->search . '%');
        }

        $resources = $query->latest()->paginate(10)->withQueryString();

        return view('admin.resources.index', compact('resources'));
    }

    public function create(): View
    {
        return view('admin.resources.create');
    }

    public function store(StoreResourceRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('resources', 'public');
        }

        Resource::create($data);

        return redirect()
            ->route('admin.resources.index')
            ->with('success', 'Pista creada correctamente.');
    }

    public function show(Resource $resource): View
    {
        return view('admin.resources.show', compact('resource'));
    }

    public function edit(Resource $resource): View
    {
        return view('admin.resources.edit', compact('resource'));
    }

    public function update(UpdateResourceRequest $request, Resource $resource)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($resource->image && Storage::disk('public')->exists($resource->image)) {
                Storage::disk('public')->delete($resource->image);
            }

            $data['image'] = $request->file('image')->store('resources', 'public');
        }

        $resource->update($data);

        return redirect()
            ->route('admin.resources.index')
            ->with('success', 'Pista actualizada correctamente.');
    }

    public function destroy(Resource $resource)
    {
        if ($resource->image && Storage::disk('public')->exists($resource->image)) {
            Storage::disk('public')->delete($resource->image);
        }

        $resource->delete();

        return redirect()
            ->route('admin.resources.index')
            ->with('success', 'Pista eliminada correctamente.');
    }
}