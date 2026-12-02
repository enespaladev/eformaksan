<?php

namespace App\Http\Controllers;

use App\Models\Seo;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index(Request $request)
    {
        $locale = $request->get('locale', 'tr');

        // Seçili dile ait kayıtları page_key anahtarıyla gruplayarak çeker
        $seos = Seo::where('locale', $locale)->get()->keyBy('page_key');
        $pages = Seo::PAGES;
        $locales = Seo::LOCALES;

        return view('backend.seo.index', compact('seos', 'pages', 'locales', 'locale'));
    }

    public function create()
    {
        return view('backend.seo.create', [
            'pages' => Seo::PAGES,
            'locales' => Seo::LOCALES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page_key'    => 'required|string|in:' . implode(',', array_keys(Seo::PAGES)),
            'locale'      => 'required|string|in:' . implode(',', Seo::LOCALES),
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'keywords'    => 'nullable|string',
        ]);

        // Varsa günceller, yoksa yeni kayıt oluşturur
        Seo::updateOrCreate(
            [
                'page_key' => $validated['page_key'],
                'locale'   => $validated['locale'],
            ],
            [
                'title'       => $validated['title'],
                'description' => $validated['description'],
                'keywords'    => $validated['keywords'],
            ]
        );

        return redirect()
            ->route('seo.index', ['locale' => $validated['locale']])
            ->with('success', 'SEO ayarları başarıyla kaydedildi.');
    }

    public function edit(Seo $seo)
    {
        return view('backend.seo.edit', [
            'seo'     => $seo,
            'pages'   => Seo::PAGES,
            'locales' => Seo::LOCALES,
        ]);
    }

    public function update(Request $request, Seo $seo)
    {
        $validated = $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'keywords'    => 'nullable|string',
        ]);

        $seo->update($validated);

        return redirect()
            ->route('seo.index', ['locale' => $seo->locale])
            ->with('success', 'SEO ayarları başarıyla güncellendi.');
    }

    public function destroy(Seo $seo)
    {
        $locale = $seo->locale;
        $seo->delete();

        return redirect()
            ->route('seo.index', ['locale' => $locale])
            ->with('success', 'SEO ayarları başarıyla silindi.');
    }
}
