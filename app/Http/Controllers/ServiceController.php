<?php

namespace App\Http\Controllers;

use App\Models\ServicePage;

class ServiceController
{
    public function show(string $slug)
    {
        $page = ServicePage::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return response()->view('service.show', ['page' => $page])
            ->header('X-Robots-Tag', $page->indexable ? 'index, follow' : 'noindex, follow');
    }
}
