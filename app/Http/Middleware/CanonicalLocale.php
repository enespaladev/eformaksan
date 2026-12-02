<?php

/*
|--------------------------------------------------------------------------
| CanonicalLocale middleware
|--------------------------------------------------------------------------
*/

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

class CanonicalLocale
{
    public function handle($request, Closure $next)
    {
        // Sadece GET isteklerinde calis. POST form gonderimlerini bozmayalim.
        if (! $request->isMethod('GET')) {
            return $next($request);
        }

        $route = $request->route();

        if (! $route) {
            return $next($request);
        }

        $currentName = $route->getName();

        if (! $currentName) {
            return $next($request);
        }

        $locale = App::getLocale();

        // ---- 1) Statik sayfalar ----------------------------------------
        foreach (config('page_slugs.pages') as $page => $namesByLocale) {

            // Bu route adi haritada var mi?
            if (! in_array($currentName, $namesByLocale, true)) {
                continue;
            }

            $expected = $namesByLocale[$locale] ?? null;

            // Aktif locale icin dogru route adi zaten buysa, dokunma.
            if (! $expected || $expected === $currentName) {
                return $next($request);
            }

            if (! Route::has($expected)) {
                return $next($request);
            }

            $params = $route->parameters();
            $params['locale'] = $locale;

            return redirect()->to(route($expected, $params), 301);
        }

        // ---- 2) Slug parametreli detay sayfalari -----------------------
        foreach (config('page_slugs.details') as $group) {

            $routes = $group['routes'];

            // Aktif route bu gruba ait mi, ait ise hangi dile?
            $matchedLocale = null;
            foreach ($routes as $lang => $def) {
                if ($def['name'] === $currentName) {
                    $matchedLocale = $lang;
                    break;
                }
            }

            if ($matchedLocale === null) {
                continue;
            }

            // Zaten dogru dildeyse dokunma.
            if ($matchedLocale === $locale) {
                return $next($request);
            }

            $target = $routes[$locale] ?? null;

            if (! $target || ! Route::has($target['name'])) {
                return $next($request);
            }

            $currentDef  = $routes[$matchedLocale];
            $currentSlug = $route->parameter($currentDef['param']);

            if (! $currentSlug) {
                return $next($request);
            }

            // Ayni kaydi bul, hedef dildeki slug'ini al.
            $model = $group['model'];

            $record = $model::where($currentDef['column'], $currentSlug)->first();

            // Kayit yok, ya da hedef dilde slug bos -> 404 daha dogru.
            if (! $record || empty($record->{$target['column']})) {
                abort(404);
            }

            return redirect()->to(route($target['name'], [
                'locale'          => $locale,
                $target['param']  => $record->{$target['column']},
            ]), 301);
        }

        // Hiçbir yönlendirmeye takılmadıysa yola devam et
        return $next($request);
    }
}