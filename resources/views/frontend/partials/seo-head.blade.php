@php
    $currentRoute = Route::current();
    $currentName  = $currentRoute ? $currentRoute->getName() : null;
    $params       = $currentRoute ? $currentRoute->parameters() : [];

    $alternates = [];   // ['tr' => 'https://...', 'en' => '...']

    if ($currentName) {

        // 1) Statik sayfalar
        foreach (config('page_slugs.pages') as $namesByLocale) {
            if (! in_array($currentName, $namesByLocale, true)) {
                continue;
            }
            foreach ($namesByLocale as $lang => $name) {
                if (Route::has($name)) {
                    $p = $params;
                    $p['locale'] = $lang;
                    $alternates[$lang] = route($name, $p);
                }
            }
            break;
        }

        // 2) Detay sayfalari
        if (empty($alternates)) {
            foreach (config('page_slugs.details') as $group) {
                foreach ($group['routes'] as $srcLang => $def) {

                    if ($def['name'] !== $currentName) {
                        continue;
                    }

                    $slug = $params[$def['param']] ?? null;
                    if (! $slug) {
                        break 2;
                    }

                    $model  = $group['model'];
                    $record = $model::where($def['column'], $slug)->first();

                    if (! $record) {
                        break 2;
                    }

                    foreach ($group['routes'] as $lang => $target) {
                        if (Route::has($target['name']) && ! empty($record->{$target['column']})) {
                            $alternates[$lang] = route($target['name'], [
                                'locale'         => $lang,
                                $target['param'] => $record->{$target['column']},
                            ]);
                        }
                    }
                    break 2;
                }
            }
        }
    }

    // Kendi dilimizin URL'i canonical olur. Haritada bulunamadiysa
    // mevcut URL'e (query string'siz) duseriz.
    $canonical = $alternates[App::getLocale()] ?? url()->current();
@endphp

<link rel="canonical" href="{{ $canonical }}">

@foreach ($alternates as $lang => $href)
    <link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}">
@endforeach

@if (isset($alternates['en']))
    <link rel="alternate" hreflang="x-default" href="{{ $alternates['en'] }}">
@endif

{{--
    NOT: og:url da canonical ile ayni olmali.
    Su an /en/kurumsal sayfasinda canonical /en/kurumsal iken
    og:url /en/corporate diyor. Layout'unda og:url'i su sekilde bagla:

        <meta property="og:url" content="{{ $canonical }}">
--}}