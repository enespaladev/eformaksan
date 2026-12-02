@php
    /** @var \Illuminate\Routing\Route|null $currentRoute */
    $currentRoute = Route::current();
    $currentName  = $currentRoute ? $currentRoute->getName() : null;
    $params       = $currentRoute ? $currentRoute->parameters() : [];

    /**
     * Verilen dil icin bu sayfanin karsiligi olan URL'i uretir.
     * Karsiligi yoksa null doner -> o dil icin ana sayfaya dusulur.
     */
    $urlFor = function (string $lang) use ($currentName, $params) {

        if (! $currentName) {
            return null;
        }

        // 1) Statik sayfalar
        foreach (config('page_slugs.pages') as $namesByLocale) {
            if (in_array($currentName, $namesByLocale, true)) {
                $target = $namesByLocale[$lang] ?? null;
                if ($target && Route::has($target)) {
                    $p = $params;
                    $p['locale'] = $lang;
                    return route($target, $p);
                }
                return null;
            }
        }

        // 2) Slug parametreli detay sayfalari
        foreach (config('page_slugs.details') as $group) {
            foreach ($group['routes'] as $srcLang => $def) {

                if ($def['name'] !== $currentName) {
                    continue;
                }

                $target = $group['routes'][$lang] ?? null;
                if (! $target || ! Route::has($target['name'])) {
                    return null;
                }

                $slug = $params[$def['param']] ?? null;
                if (! $slug) {
                    return null;
                }

                $model  = $group['model'];
                $record = $model::where($def['column'], $slug)->first();

                if (! $record || empty($record->{$target['column']})) {
                    return null;   // o dilde cevirisi yok
                }

                return route($target['name'], [
                    'locale'         => $lang,
                    $target['param'] => $record->{$target['column']},
                ]);
            }
        }

        return null;
    };
@endphp

<div class="language-selector">
    <ul>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink"
               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fi fi-{{ Config::get('lang-flag')[App::getLocale()] }}"></i>
                {{ Config::get('languages')[App::getLocale()] }}
            </a>

            <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                @foreach (Config::get('languages') as $lang => $language)
                    @continue($lang === App::getLocale())

                    @php
                        // Karsiligi yoksa o dilin ana sayfasina gonder.
                        $href = $urlFor($lang) ?? route('home', ['locale' => $lang]);
                    @endphp

                    <a class="dropdown-item" href="{{ $href }}">
                        <i class="fi fi-{{ Config::get('lang-flag')[$lang] }}"></i>
                        {{ $language }}
                    </a>
                @endforeach
            </div>
        </li>
    </ul>
</div>