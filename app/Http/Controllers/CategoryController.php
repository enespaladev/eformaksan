<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private const LOCALES = ['tr', 'en', 'ru', 'ar'];

    public function index()
    {
        return view('backend.category.index', [
            'categories' => Category::getAllCategory(),
        ]);
    }

    public function test()
    {
        return view('backend.category.test');
    }

    public function create()
    {
        return view('backend.category.create', [
            'parent_cats' => Category::where('is_parent', 1)->orderBy('title_tr', 'ASC')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCategory($request);
        $data = $this->appendSlugs($data);

        $status = Category::create($data);

        return redirect()
            ->route('category.index')
            ->with($status ? 'success' : 'error', $status ? 'Kategori Başarıyla Eklendi' : 'Hata, Lütfen Tekrar Deneyin!');
    }

    public function edit(string $locale, $id)
    {
        return view('backend.category.edit', [
            'category'    => Category::findOrFail($id),
            'parent_cats' => Category::where('is_parent', 1)->get(),
            'locale'      => $locale,
        ]);
    }

    public function update(Request $request, string $locale, $id)
    {
        $category = Category::findOrFail($id);

        $data = $this->validateCategory($request, isUpdate: true);
        $data = $this->appendSlugs($data, ignoreId: $category->id);

        $status = $category->update($data);

        return redirect()
            ->route('category.index')
            ->with('locale', $locale)
            ->with($status ? 'success' : 'error', $status ? 'Kategori Başarıyla Güncellendi' : 'Hata, Lütfen Tekrar Deneyin!');
    }

    public function destroy(string $locale, $id)
    {
        $category = Category::findOrFail($id);
        $childIds = Category::where('parent_id', $id)->pluck('id');

        if ($category->delete()) {
            if ($childIds->isNotEmpty()) {
                Category::shiftChild($childIds);
            }
            return redirect()->route('category.index')->with(['locale' => $locale, 'success' => 'Kategori Başarıyla Silindi']);
        }

        return redirect()->route('category.index')->with(['locale' => $locale, 'error' => 'Kategori Silinemedi']);
    }

    public function getChildByParent(Request $request, string $locale)
    {
        Category::findOrFail($request->id);
        $children = Category::getChildByParentID($request->id);

        return response()->json([
            'status' => count($children) > 0,
            'msg'    => '',
            'data'   => count($children) > 0 ? $children : null,
        ]);
    }

    /**
     * Ortak validasyon kuralları.
     */
    private function validateCategory(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'photo'     => 'string|nullable',
            'status'    => ($isUpdate ? 'required' : 'nullable') . '|in:active,inactive',
            'is_parent' => 'sometimes|in:0',
            'parent_id' => 'nullable|exists:categories,id',
        ];

        foreach (self::LOCALES as $lang) {
            $rules["title_{$lang}"]   = 'string|nullable';
            $rules["summary_{$lang}"] = 'string|nullable';
        }

        $validated = $request->validate($rules);
        $validated['is_parent'] = $request->input('is_parent', 1);

        // Ana kategori seçildiyse parent_id'yi temizle
        if ((int) $validated['is_parent'] === 1) {
            $validated['parent_id'] = null;
        }

        return $validated;
    }

    /**
     * Tüm diller için benzersiz slug üretir.
     */
    private function appendSlugs(array $data, ?int $ignoreId = null): array
    {
        foreach (self::LOCALES as $lang) {
            $title = $data["title_{$lang}"] ?? null;

            if (blank($title)) {
                $data["slug_{$lang}"] = null;
                continue;
            }

            // Arapça ve Kiril (Rusça) karakterlerin Str::slug tarafından silinmemesi için dil parametresi verilir
            $slugLocale = in_array($lang, ['ru', 'ar']) ? $lang : 'tr';
            $slug = Str::slug($title, '-', $slugLocale);

            $exists = Category::where("slug_{$lang}", $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists();

            if ($exists) {
                $slug .= '-' . now()->format('ymdis') . '-' . rand(0, 999);
            }

            $data["slug_{$lang}"] = $slug;
        }

        return $data;
    }
}
