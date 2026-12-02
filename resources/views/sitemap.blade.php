<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">

    <!-- 1) Statik Sayfalar (config/page_slugs.php -> pages) -->
    <url>
        <loc>{{ url('/') }}</loc>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>

    @foreach (config('page_slugs.pages') as $pageGroup => $locales)
        @foreach ($locales as $lang => $routeName)
            @if (Route::has($routeName))
            <url>
                <loc>{{ route($routeName, ['locale' => $lang]) }}</loc>
                <changefreq>monthly</changefreq>
                <priority>0.8</priority>
            </url>
            @endif
        @endforeach
    @endforeach

    <!-- 2) Dinamik Sayfalar (Controller'dan Gelen $dynamicUrls) -->
    @foreach ($dynamicUrls as $url)
    <url>
        <loc>{{ $url['loc'] }}</loc>
        <lastmod>{{ $url['lastmod'] }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    @endforeach

</urlset>