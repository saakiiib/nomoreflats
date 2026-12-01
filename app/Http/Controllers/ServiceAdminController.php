<?php

namespace App\Http\Controllers;

use App\Models\ServicePage;
use Illuminate\Http\Request;

class ServiceAdminController
{
    private function guard(Request $r): void
    {
        if (!$r->session()->get('nmf_admin')) {
            abort(403);
        }
    }

    public function index(Request $r)
    {
        $this->guard($r);

        return view('admin.service-index', [
            'services' => ServicePage::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(Request $r)
    {
        $this->guard($r);

        return view('admin.service-edit', ['service' => new ServicePage]);
    }

    public function edit(Request $r, ServicePage $service)
    {
        $this->guard($r);

        return view('admin.service-edit', ['service' => $service]);
    }

    public function save(Request $r, ?ServicePage $service = null)
    {
        $this->guard($r);

        $data = $r->validate([
            'title' => 'required|string|max:150',
            'slug' => 'required|alpha_dash|max:180|unique:service_pages,slug,' . ($service?->id ?? 'NULL'),
            'icon' => 'nullable|string|max:20',
            'short_description' => 'nullable|string|max:600',
            'details' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'image_alt' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:320',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        if ($r->hasFile('image_file')) {
            $dir = public_path('assets/services');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $r->file('image_file');
            $name = ($data['slug'] ?: 'service') . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $name);
            $data['image'] = 'assets/services/' . $name;
        }

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $r->boolean('is_active');
        $data['indexable'] = $r->boolean('indexable');
        unset($data['image_file']);

        $service = $service ?: new ServicePage();
        $service->fill($data)->save();

        return redirect('/admin/services')->with('status', 'Service saved');
    }
}
