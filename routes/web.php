<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BayilikController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\IletisimController;
use App\Http\Controllers\InsanKaynaklariController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\MailSettingsController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostCategoryController;
use App\Http\Controllers\PostCommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostTagController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TeklifController;
use App\Http\Controllers\UsersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Sıralama: auth -> genel -> locale'li frontend -> admin -> yardımcı uçlar
*/

Auth::routes(['register' => false]);

/*
|--------------------------------------------------------------------------
| Genel / SEO
|--------------------------------------------------------------------------
*/
Route::get('/sitemap.xml', [SitemapController::class, 'index']);

// Prefix'siz eski URL'leri varsayılan dile 301 ile yolla
Route::get('/', fn() => redirect('/en', 301));

Route::fallback(function (Request $request) {
    $path = $request->path();

    // Zaten bir locale ile başlıyorsa gerçek 404'tür
    if (preg_match('#^(tr|en|ar|ru)(/|$)#', $path)) {
        abort(404);
    }

    return redirect("/en/{$path}", 301);
});

/*
|--------------------------------------------------------------------------
| Frontend ({locale} prefix'li)
|--------------------------------------------------------------------------
| Not: Dil başına ayrı URI'ler SEO için korunuyor (mevcut URL'ler değişmesin).
| Route isimleri URI ile aynı, böylece view'lardaki route('...') çağrıları çalışır.
*/
Route::prefix('{locale}')
    ->where(['locale' => 'tr|en|ar|ru'])
    ->middleware(['localize', 'canonical.locale'])
    ->group(function () {

        Route::get('/', [FrontendController::class, 'home'])->name('home');

        // Slug'sız sayfalar: controller metodu => URI listesi (isim = URI)
        $pages = [
            'kurumsal'        => ['kurumsal', 'corporate', 'corporate-ru', 'corporate-ar'],
            'productLists'    => ['urunler', 'product-lists', 'product-lists-ru', 'product-lists-ar'],
            'blog'            => ['blog', 'blog-ru', 'blog-ar'],
            'insankaynaklari' => ['insan-kaynaklari', 'human-resource', 'human-resource-ru', 'human-resource-ar'],
        ];

        foreach ($pages as $method => $uris) {
            foreach ($uris as $uri) {
                Route::get($uri, [FrontendController::class, $method])->name($uri);
            }
        }

        // Slug'lı sayfalar: uri => [slug parametresi, controller metodu, route ismi]
        $slugPages = [
            // Ürün detay
            'urundetay'        => ['slug_tr', 'productDetail',   'urundetay'],
            'product-detail'   => ['slug_en', 'productDetailEn', 'product-detail'],
            'product-detail-ru' => ['slug_ru', 'productDetailRu', 'product-detail-ru'],
            'product-detail-ar' => ['slug_ar', 'productDetailAr', 'product-detail-ar'],

            // Ürün kategori
            'urun-kategori'  => ['slug_tr', 'productCat',   'urun-kategori'],
            'product-cat'    => ['slug_en', 'productCatEn', 'product-cat'],
            'product-cat-ru' => ['slug_ru', 'productCatRu', 'product-cat-ru'],
            'product-cat-ar' => ['slug_ar', 'productCatAr', 'product-cat-ar'],

            // Blog detay
            'blog-detay'      => ['slug_tr', 'blogDetay',   'blog.detay'],
            'blog-detail'     => ['slug_en', 'blogDetail',  'blog.detail'],
            'blog-detail-ru'  => ['slug_ru', 'blogDetailRu', 'blog.detail-ru'],
            'blog-detail-ar'  => ['slug_ar', 'blogDetailAr', 'blog.detail-ar'],
        ];

        foreach ($slugPages as $uri => [$param, $method, $name]) {
            Route::get($uri . '/{' . $param . '}', [FrontendController::class, $method])->name($name);
        }

        Route::post('urundetay/teklif', [FrontendController::class, 'teklif'])->name('urundetay/teklif');

        // Bayilik
        foreach (['bayilik', 'dealership', 'dealership-ru', 'dealership-ar'] as $uri) {
            Route::get($uri, [BayilikController::class, 'create'])->name($uri);
        }
        Route::post('bayilik', [BayilikController::class, 'store'])->name('bayilik.store');

        // İnsan Kaynakları (GET listesi yukarıdaki $pages döngüsünde; burada form/CRUD)
        Route::post('insan-kaynaklari/message', [InsanKaynaklariController::class, 'message'])
            ->name('insan-kaynaklari.message');

        foreach ($pages['insankaynaklari'] as $uri) {
            Route::resource($uri, InsanKaynaklariController::class)->except(['index']);
        }

        // İletişim (mevcut davranış korunuyor: GET => IletisimController@index)
        foreach (['iletisim', 'contact', 'contact-ru', 'contact-ar'] as $uri) {
            Route::get($uri, [FrontendController::class, 'iletisim'])->name($uri);
            Route::post($uri, [IletisimController::class, 'store'])->name($uri . '.store');
        }

        Route::get('privacy-policy', [FrontendController::class, 'gizlilik'])->name('gizlilik-politikalari');

        // Kullanıcı girişi / kaydı
        Route::get('user/login', [FrontendController::class, 'login'])->name('login.form');
        Route::post('user/login', [FrontendController::class, 'loginSubmit'])->name('login.submit');
        Route::get('user/logout', [FrontendController::class, 'logout'])->name('user.logout');

        Route::get('user/register', [FrontendController::class, 'register'])->name('register.form');
        Route::post('user/register', [FrontendController::class, 'registerSubmit'])->name('register.submit');

        // Auth::routes() 'password.reset' ismini kullanıyor; çakışmasın diye yeniden adlandırıldı
        Route::post('password-reset', [FrontendController::class, 'showResetForm'])->name('locale.password.reset');
    });

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['admin.defaults', 'auth', 'admin'])
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])->name('admin');
        Route::view('file-manager', 'backend.layouts.file-manager')->name('file-manager');

        // Profil / ayarlar
        Route::get('profile', [AdminController::class, 'profile'])->name('admin-profile');
        Route::post('profile/{id}', [AdminController::class, 'profileUpdate'])->name('profile-update');

        Route::get('settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('setting/update', [AdminController::class, 'settingsUpdate'])->name('settings.update');

        Route::get('mail-settings', [MailSettingsController::class, 'index'])->name('mailsettings');
        Route::post('mail-setting-update', [MailSettingsController::class, 'update'])->name('mailsettings.update');

        Route::get('change-password', [AdminController::class, 'changePassword'])->name('change.password.form');
        Route::post('change-password', [AdminController::class, 'changPasswordStore'])->name('change.password');

        // İçerik yönetimi
        Route::resource('users', UsersController::class);
        Route::resource('banner', BannerController::class);
        Route::resource('category', CategoryController::class);
        Route::resource('product', ProductController::class);
        Route::resource('post-category', PostCategoryController::class);
        Route::resource('post-tag', PostTagController::class);
        Route::resource('post', PostController::class);
        Route::resource('teklif-yonetim', TeklifController::class);

        // Standart CRUD işlemleri için tek satır yeterli
        Route::resource('seo', SeoController::class)->except(['show']);
        // Opsiyonel: Tüm sayfaların SEO ayarlarını dil bazlı tek formda güncellemek istersen:
        Route::post('seo/bulk-update', [SeoController::class, 'bulkUpdate'])->name('seo.bulk-update');

        // Mesajlar (messages.five, resource'tan ÖNCE olmalı yoksa message/{message} yakalar)
        Route::get('message/five', [MessageController::class, 'messageFive'])->name('messages.five');
        Route::resource('message', MessageController::class);

        // Bildirimler
        Route::get('notifications', [NotificationController::class, 'index'])->name('all.notification');
        Route::get('notification/{id}', [NotificationController::class, 'show'])->name('admin.notification');
        Route::delete('notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');

        // İnsan Kaynakları / Bayilik yönetimi
        // (frontend'deki 'insan-kaynaklari' ismiyle çakışıyordu)
        Route::get('insan-kaynaklari', [InsanKaynaklariController::class, 'index'])->name('admin.insan-kaynaklari');
        Route::get('bayilik-yonetim', [BayilikController::class, 'index'])->name('bayilik-yonetim');

        // TODO: debug rotası, canlıda gerekmiyorsa sil
        Route::get('test', [CategoryController::class, 'test'])->name('test');
    });

/*
|--------------------------------------------------------------------------
| Dosya yöneticisi
|--------------------------------------------------------------------------
*/
Route::prefix('laravel-filemanager')
    ->middleware(['web', 'auth'])
    ->group(function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });

/*
|--------------------------------------------------------------------------
| Yardımcı / AJAX uçları
|--------------------------------------------------------------------------
*/
Route::match(['get', 'post'], 'filter', [FrontendController::class, 'productFilter'])->name('shop.filter');

Route::post('subscribe', [FrontendController::class, 'subscribe'])->name('subscribe');
Route::post('coupon-store', [CouponController::class, 'couponStore'])->name('coupon-store');

Route::post('api/fetch-states', [BayilikController::class, 'fetchState']);
Route::post('api/fetch-cities', [BayilikController::class, 'fetchCity']);
Route::post('category/{id}/child', [CategoryController::class, 'getChildByParent']);

// Ürün yorumu / blog yorumu
Route::resource('review', ProductReviewController::class);
Route::post('product/{slug}/review', [ProductReviewController::class, 'store'])->name('review.store');

Route::post('post/{slug}/comment', [PostCommentController::class, 'store'])->name('post-comment.store');
Route::resource('comment', PostCommentController::class);

// TODO: herkese açık mail gönderme ucu, kaldır ya da admin grubuna taşı
Route::get('mailgonder', [MailController::class, 'send']);
