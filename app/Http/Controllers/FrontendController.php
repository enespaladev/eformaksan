<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\TeklifMail;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\MailSetting;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\Models\Product;
use App\Models\Seo;
use App\Models\Settings;
use App\Models\Teklif;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Newsletter;

class FrontendController extends Controller
{
    /**
     * Ortak SEO verisini tek merkezden getirir.
     */
    private function getSeo()
    {
        return Seo::orderBy('id', 'DESC')->get();
    }

    public function index(Request $request)
    {
        return redirect()->route($request->user()->role);
    }

    public function test()
    {
        return view('frontend.pages.test');
    }

    public function gizlilik()
    {
        $seo = $this->getSeo();

        $sections = [
            [
                'title' => "1.Genel",
                'content' => "
                    Bundan böyle “Efor Makina” olarak anılacak Efor Kuruyemiş Makinaları İmalat San Ve Tic. Ltd. Şti, web sitesini ziyaret edenlerin gizliliğini korumayı ilke olarak benimsemiştir.
                    Bu kapsamda Efor Makina olarak, kişisel verilerin hukuka uygun işlenmesi adına 6698 sayılı Kişisel Verilerin Korunması Kanunu (“Kanun“) hükümlerine, Kişisel Verileri Koruma Kurulu (“Kurul“) kararlarına ve uygun düştüğü ölçüde Avrupa Birliği Veri Koruma Tüzüğü (“GDPR“) hükümlerine uyum sağlamak için gerekli her türlü tedbir ve aksiyonu alıyoruz.
                    Sizleri, kullanıcılara ilişkin ne tür bilgilerin Efor Makina tarafından işlendiğini ve bunların nasıl kullanıldığı konusunda bilgilendirmek istiyoruz. Aynı zamanda sizleri, veri sahibi olarak ilgili haklarınızı nasıl kullanabileceğinize dair bilgilendireceğiz.
                    İşbu Gizlilik ve Çerez Politikası‘na ilişkin olası değişiklikler bu sayfada yayımlanacaktır. Bu çerçevede, hangi bilgilerin saklandığına ve bu bilgilerin nasıl kullanıldığına dair güncel olarak bilgi almanıza olanak sağlanacaktır.
                    İşbu Gizlilik ve Çerez Politikası , Efor Makina sitesinden bağlantı uzantısı verilmiş başka web siteleri için geçerli değildir.",
            ],
            [
                'title' => "2.Kişisel verilerin toplanması, kullanımı ve işlenmesi",
                'content' => "
                    Sorumlu kuruluşun adı: Efor Kuruyemiş Makinaları İmalat San. Ve Tic. Ltd. Şti
                    Sorumlu kuruluşun adresi: Eskihisar mah. 8000 sok No:21 /1 Merkezefendi Denizli Türkiye
                    Efor Makina, ilgili kişisel verileri bu web sitesini kullanıcılara sunmak ve bu sitenin uygun şekilde çalıştığının ve gerekli ölçüde güvenliğin sağlandığının temin edilmesi doğrultusunda kullanır. Bu kapsam dışında kalan ve veriler üzerinde gerçekleştirilen her işlem, diğer yasal yükümlülükler, izinler, Efor Makina’nın meşru menfaatinin bulunduğu haller zemininde ya da ilgili kullanıcının Efor Makina’ya verdiği açık rıza çerçevesinde gerçekleşmektedir.
                    Efor Makina, ilgili verileri özel olarak şu amaçlar doğrultusunda saklar ve işler:
                    Kullanıcılar web sitesini ziyaret ettiğinde Efor Makina belirli verileri otomatik olarak toplar ve saklar. Bu verilere: Talep edilen içeriği (örn. özellikle içeriği, metinleri, görselleri ve indirme için sağlanan veri dosyalarını vb.) iletebilmek için gerek duyulan, ilgili uç cihaza tahsis edilmiş IP adresi ya da cihaz kimliği, kullanıcıların web sitesi bağlamındaki aktiviteleri, ilgili uç cihaz türü, kullanılan tarayıcı türü ve kullanım tarihi ve saati dahildir.
                    Efor Makina bu bilgileri amaç dışında kullanımı tespit ve takip edebilmek üzere 7 gün süreyle saklamaktadır.
                    Aynı zamanda Efor Makina, hizmetlerin sunumunu, özelliklerini, işlevlerini ve genel yönetim görevlerini geliştirmek için de bu bilgileri kullanır.
                    Bunların yanında Efor Makina, yukarıda verilen amaçlar doğrultusunda söz konusu verilere artık gerek duyulmadığında, IP adresleri de dahil olmak üzere kullanımdaki verileri usule aykırı gecikme olmaksızın siler ya da anonim hale getirir.
                    İlgili verilerin işlenmesi ve kullanımı, (1) işlemenin web sitesinin sunulabilmesi için gerekli olduğu; ya da (2) Efor Makina’nın, web sitesinin işlevselliğini ve sorunsuz biçimde çalışmasını, aynı zamanda da kullanıcıların gereksinimlerine uygun olmasını temin eden ve geliştiren meşru bir menfaate sahip olduğu durumlarda, bu işlemlerin yapılabilmesine imkan sağlayan ilgili yasa hükümlerinin oluşturduğu zemin doğrultusunda gerçekleştirilmektedir.
                    Toplanan verilerin alıcılarına; sorumlu bulunan kurum içi departmanların üyeleri, Efor Makina’ya bağlı diğer şirketler, dış hizmet sağlayıcıları (örn. hosting ve içerik yönetimi, pazarlama ajansları, sağladıkları hizmetler dolayısıyla gerekli olması halinde diğer üçüncü taraf sağlayıcılar), ilgili yükümlülükleri ve yetkileri çerçevesinde; örneğin, resmi bir talepte bulunulması ya da Efor Makina’nın sahip olduğu hakları tespit etmek, uygulamak ya da savunmak üzere gerekli olması halinde ilgili yetkililer ve Efor Makina şirketlerinin mevcut hissedarları ya da satış, birleşme ya da satın alma durumunda gelecekteki hissedarları dahil olabilir.",
            ],
            [
                'title' => "3.Kişisel Verilerin İşlenme Amaçları",
                'content' => "İletişim / Müşteri Talep Formu
                    İletişim bilgilerinizi web sitemizde yer alan ”İletişim” isimli iletişim formu üzerinden veya ilgili sekmede yer alan çağrı merkezi numaralarımız aracılığıyla bizimle paylaşmış olabilirsiniz.
                    Size ait verileri talebinize cevap vermek amacıyla kullanacağız.
                    Verilerinizin işlenmesi ve kullanımı, mevcut talebinizi karşılamak için işlemenin gerekli olması halinde bunun yapılabilmesine imkan sağlayan yasa hükümlerinin ve/veya Efor Makina’nın meşru menfaatinin oluşturduğu zemin doğrultusunda gerçekleştirilmektedir.
                    Herhangi bir açık rıza beyanı vasıtasıyla daha uzun bir süre için onay vermediğiniz durumda, verileri yalnızca yukarıda verilen hedefi gerçekleştirmek için gerekli süre ya da herhangi bir yasal saklama zorunluluğunun gerektirdiği dönem boyunca saklayacağız.",
            ],
            [
                'title' => "4.Çerezler (Cookie'ler), Pikseller, ve benzer teknolojiler",
                'content' => "Bu web sitesi, çerezleri ve benzeri teknolojileri kullanmaktadır. Çerezler, web sitemizi kullanmak için gerekli olan ve tarayıcınız tarafından sabit diskinize geçici olarak depolanan küçük veri birimleridir. Bir çerez genellikle, rastgele şekilde oluşturulmuş bir sayıdan oluşan ve cihazınıza depolanan benzersiz bir tanımlayıcı içerir. Bu tanımlayıcıların bazıları web sitesi oturumunuz sona erdiğinde geçerliliğini yitirirken, bazıları ise daha uzun süreler boyunca cihazınızda kalabilir. Teknik açıdan gerekli çerezler otomatik olarak kullanılacaktır. Diğer çerezler (ya da benzeri teknolojiler) yalnızca ön onayınız üzerine uygulanacaktır.
                Farklı türde çerezler bulunmaktadır. Birinci taraf çerezleri, ziyaret edilen web sitesi tarafından yerleştirilir ve yalnızca o web sitesi tarafından okunabilir. Üçüncü taraf çerezleri ise, kullandığımız çeşitli servisler için hizmet aldığımız diğer kuruluşlar tarafından yerleştirilmektedir. Buna örnek olarak, web sitemizde beğenilen ya da beğenilmeyen içerikleri tespit edebilmek amacıyla bizim adımıza çerezler yerleştiren harici analitik hizmeti sağlayıcıları kullanıyoruz. Buna ek olarak, ziyaret ettiğiniz web sitesi, örneğin, YouTube gibi bir kaynaktan alınmış gömülü bir içerik barındırabilir ve çerezler bu kaynak tarafından da yerleştirilebilir.
                Bir piksel genellikle, içerik kişiselleştirme ya da tarayıcı deneyimini daha etkili ve kolay hâle getirme amacı doğrultusunda bir web sitesine yerleştirilen ve IP adresi, tarayıcı türü, erişim zamanı ya da önceden ayarlanan çerezler gibi belirli verileri toplayan yalnızca 1 piksel x 1 piksel ölçülerindeki şeffaf bir görseldir. Piksellerin çerezleri oluşturup yönetmesi nedeniyle sıklıkla çerezlerle birlikte kullanılırlar.
                Web sitesi, onay vermeniz halinde cihazın işletim sistemi, tarayıcısı, yüklü yazı tipleri, IP adresi, eklentileri ve daha detaylı bilgileri toplayacaktır. Bu sayede cihaz, kullanıcıya ilişkin pazarlama amaçları doğrultusunda yeniden tanınabilir.",
            ],
            [
                'title' => "5.Veri Sahibi Olarak Haklarınız",
                'content' => "
                    Her zaman için verilerinize erişme hakkınızı kullanabilirsiniz. Buna ek olarak, ilgili şartlar yerine getirildiği takdirde Kanun’un 11. maddesinde yer alan haklarınızı ve şu haklarınızı da kullanabilirsiniz:
                    Düzeltme hakkı
                    Silme hakkı
                    İşlemeyi kısıtlama hakkı
                    Yetkili veri koruma denetim kurumu üzerinden bir şikayet oluşturma hakkı
                    Veri taşınabilirliği hakkı (25 Mayıs 2018 itibariyle)

                    İtiraz hakkı
                    Kişisel verilerinizin, Efor Makina'nın yasal bir faydaya sahip olduğu zeminde işlenmesine ilişkin etkinlikler söz konusu olduğunda, içinde bulunduğunuz özel durum sonucunda oluşan gerekçeler dolayısıyla, her zaman için kişisel verilerinizin işlenmesine itiraz hakkınız bulunmaktadır. Efor Makina, verilerin işlenmesine ilişkin olarak korunması gereken ve çıkarlarınızın, haklarınızın ve özgürlüklerinizin üzerinde yer alan önemli bir gerekçe olduğunu kanıtlayamadığı ya da bu işlem yasal hak taleplerde bulunmak, bu talepleri kullanmak ya da savunmak gibi amaçlara hizmet etmediği sürece Efor Makina verilerin işlenmesini durduracaktır
                    Kişisel verilerinizin işlenmesine onay vermeniz halinde, bundan böyle geçerli olmak üzere bu onayınızı geri çekebilirsiniz.
                    Kanun kapsamında, kişisel verilerinizle ilgili her türlü talep, şikâyet ve önerilerinizi, kimliğinizi tevsik edici belgeler ve talebinizi içeren dilekçeniz ile aşağıdaki adresimize ulaştırabilir veya güvenli elektronik imza kullanmak suretiyle şirketimizin info@eformaksan.com kayıtlı elektronik posta adresine gönderebilirsiniz.",
            ],
            [
                'title' => "6.Politika Değişiklikleri",
                'content' => "Bu gizlilik politikasını zaman zaman güncelleyebiliriz. Önemli değişiklikler olması durumunda, sitemizde bir bildirim yayınlayacağız ve gerekirse sizinle e-posta yoluyla iletişime geçeceğiz.",
            ],
        ];

        return view('frontend.pages.gizlilik', compact('sections', 'seo'));
    }

    public function home()
    {
        $locale = app()->getLocale();

        $seo = Seo::where('page_key', 'anasayfa')
            ->where('locale', $locale)
            ->first() ?? $this->getSeo();

        $banners = Banner::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        $posts = Post::where('status', 'active')->latest()->take(3)->get();
        $setting = Settings::first();

        return view('frontend.index', compact('seo', 'banners', 'categories', 'posts', 'setting'));
    }

    public function kurumsal()
    {
        $seo = $this->getSeo();

        return view('frontend.pages.kurumsal', compact('seo'));
    }

    public function iletisim()
    {
        $seo = $this->getSeo();

        return view('frontend.pages.iletisim', compact('seo'));
    }

    public function insankaynaklari()
    {
        $seo = $this->getSeo();

        return view('frontend.pages.ik', compact('seo'));
    }

    public function bayilik()
    {
        $seo = $this->getSeo();

        return view('frontend.pages.bayilik', compact('seo'));
    }

    /* =========================================================================
       ÜRÜN DETAY METODLARI (TR / EN / RU / AR)
       ========================================================================= */

    public function productDetail(string $locale, $slug)
    {
        $urun_detay = Product::getProductBySlug($slug);
        $seo = $this->getSeo();

        if ($urun_detay) {
            return view('frontend.pages.urun_detay', compact('urun_detay', 'locale', 'seo'));
        }

        $products = Product::where('status', 'active')->get();
        return view('frontend.pages.urun-listesi', compact('products', 'seo'));
    }

    public function productDetailEn(string $locale, $slug_en)
    {
        $urun_detay = Product::getProductBySlugEn($slug_en);
        $seo = $this->getSeo();

        if ($urun_detay) {
            return view('frontend.pages.urun_detay', compact('urun_detay', 'locale', 'seo'));
        }

        $products = Product::where('status', 'active')->get();
        return view('frontend.pages.urun-listesi', compact('products', 'seo'));
    }

    public function productDetailRu(string $locale, $slug_ru)
    {
        $urun_detay = Product::getProductBySlugRu($slug_ru);
        $seo = $this->getSeo();

        if ($urun_detay) {
            return view('frontend.pages.urun_detay', compact('urun_detay', 'locale', 'seo'));
        }

        $products = Product::where('status', 'active')->get();
        return view('frontend.pages.urun-listesi', compact('products', 'seo'));
    }

    public function productDetailAr(string $locale, $slug_ar)
    {
        $urun_detay = Product::getProductBySlugAr($slug_ar);
        $seo = $this->getSeo();

        if ($urun_detay) {
            return view('frontend.pages.urun_detay', compact('urun_detay', 'locale', 'seo'));
        }

        $products = Product::where('status', 'active')->get();
        return view('frontend.pages.urun-listesi', compact('products', 'seo'));
    }

    /* =========================================================================
       TEKLİF FORMU VE JSON YANITLAR
       ========================================================================= */

    public function teklif(Request $request)
    {
        $requestData = $request->all();
        $mail_settings = MailSetting::first();

        $telefonRaw = $requestData['telefon2'] ?? $request->telefon ?? '';
        $telefon = preg_replace('/\s+/u', '', trim($telefonRaw));

        $ip = $request->getClientIp();
        $data = \Location::get($ip);

        $details = [
            'name' => $request->ad_soyad,
            'email' => $request->e_posta,
            'phone' => $request->telefon,
            'product_name' => $request->urun_adi,
            'msg' => $request->message,
        ];

        if (empty($details['name'])) {
            return $this->jsonError('name_required');
        }

        if (empty($details['email'])) {
            return $this->jsonError('email_required');
        }

        if (empty($details['phone'])) {
            return $this->jsonError('phone_required');
        }

        if (str_contains($telefon, 'X')) {
            return $this->jsonError('phone_invalid_format');
        }

        if ($mail_settings && $mail_settings->status === 'active') {
            Mail::to('it@eformaksan.com')->send(new TeklifMail($details, $data));
            Teklif::create($requestData);

            return $this->jsonSuccess('success');
        }

        return $this->jsonError('try_again_later');
    }

    private function jsonError($type)
    {
        return response()->json([
            'code' => 400,
            'title' => $this->getMessage($type, 'title'),
            'msg' => $this->getMessage($type, 'msg'),
        ]);
    }

    private function jsonSuccess($type)
    {
        return response()->json([
            'code' => 200,
            'title' => $this->getMessage($type, 'title'),
            'msg' => $this->getMessage($type, 'msg'),
        ]);
    }

    /**
     * Lokalizasyona göre mesajları döner
     */
    private function getMessage($type, $key)
    {
        $messages = [
            'tr' => [
                'name_required' => ['title' => 'Hata', 'msg' => 'Lütfen Ad Soyad Alanını Doldurunuz'],
                'email_required' => ['title' => 'Hata', 'msg' => 'Lütfen E-Posta Alanını Doldurunuz'],
                'phone_required' => ['title' => 'Hata', 'msg' => 'Lütfen Telefon Alanını Doldurunuz'],
                'phone_invalid_format' => ['title' => 'Hata', 'msg' => 'Lütfen Telefon Formatını Doğru Giriniz'],
                'try_again_later' => ['title' => 'Hata', 'msg' => 'Lütfen Daha Sonra Tekrar Deneyiniz.'],
                'success' => ['title' => 'Teşekkürler', 'msg' => 'Mesajınız ulaştı teşekkür ederiz.'],
            ],
            'en' => [
                'name_required' => ['title' => 'Error', 'msg' => 'Please Fill in the Name and Surname Field'],
                'email_required' => ['title' => 'Error', 'msg' => 'Please Fill In the E-Mail Field'],
                'phone_required' => ['title' => 'Error', 'msg' => 'Please Fill in the Phone Field'],
                'phone_invalid_format' => ['title' => 'Error', 'msg' => 'Please Enter the Phone Format Correctly'],
                'try_again_later' => ['title' => 'Error', 'msg' => 'Please Try Again'],
                'success' => ['title' => 'Thank You', 'msg' => 'Your message has been received. Thank you.'],
            ],
            'ru' => [
                'name_required' => ['title' => 'ошибка', 'msg' => 'Пожалуйста, заполните поле Имя и фамилия'],
                'email_required' => ['title' => 'ошибка', 'msg' => 'Пожалуйста, заполните поле электронной почты'],
                'phone_required' => ['title' => 'ошибка', 'msg' => 'Пожалуйста, заполните поле телефона'],
                'phone_invalid_format' => ['title' => 'ошибка', 'msg' => 'Пожалуйста, правильно введите формат телефона'],
                'try_again_later' => ['title' => 'ошибка', 'msg' => 'Пожалуйста, попробуйте позже'],
                'success' => ['title' => 'Спасибо', 'msg' => 'Ваше сообщение было получено. Спасибо.'],
            ],
            'ar' => [
                'name_required' => ['title' => 'خطأ', 'msg' => 'يرجى ملء حقل الاسم واللقب'],
                'email_required' => ['title' => 'خطأ', 'msg' => 'يرجى ملء حقل البريد الإلكتروني'],
                'phone_required' => ['title' => 'خطأ', 'msg' => 'يرجى ملء حقل الهاتف'],
                'phone_invalid_format' => ['title' => 'خطأ', 'msg' => 'الرجاء إدخال تنسيق الهاتف بشكل صحيح'],
                'try_again_later' => ['title' => 'خطأ', 'msg' => 'يرجى المحاولة مرة أخرى'],
                'success' => ['title' => 'شكرا', 'msg' => 'تم استلام رسالتك.'],
            ],
        ];

        $locale = App::getLocale();
        return $messages[$locale][$type][$key] ?? 'Mesaj tanımlı değil';
    }

    /* =========================================================================
       ÜRÜN LİSTELEME, FİLTRELEME VE KATEGORİLER
       ========================================================================= */

    public function productGrids(Request $request)
    {
        $seo = $this->getSeo();
        $products = Product::where('status', 'active');

        if ($request->filled('category')) {
            $slugs = explode(',', $request->category);
            $cat_ids = Category::whereIn('slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('cat_id', $cat_ids);
        }

        if ($request->filled('brand')) {
            $slugs = explode(',', $request->brand);
            $brand_ids = Brand::whereIn('slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('brand_id', $brand_ids);
        }

        if ($request->filled('sortBy')) {
            if ($request->sortBy === 'title') {
                $products->orderBy('title', 'ASC');
            } elseif ($request->sortBy === 'price') {
                $products->orderBy('price', 'ASC');
            }
        }

        if ($request->filled('price')) {
            $price = explode('-', $request->price);
            if (count($price) === 2) {
                $products->whereBetween('price', $price);
            }
        }

        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $perPage = $request->filled('show') ? (int) $request->show : 9;
        $products = $products->paginate($perPage);

        return view('frontend.pages.product-grids', compact('products', 'recent_products', 'seo'));
    }

    public function productLists(Request $request)
    {
        $seo = $this->getSeo();
        $products = Product::where('status', 'active');

        if ($request->filled('category')) {
            $slugs = explode(',', $request->category);
            $cat_ids = Category::whereIn('slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('cat_id', $cat_ids);
        }

        if ($request->filled('brand')) {
            $slugs = explode(',', $request->brand);
            $brand_ids = Brand::whereIn('slug', $slugs)->pluck('id')->toArray();
            $products->whereIn('brand_id', $brand_ids);
        }

        if ($request->filled('sortBy')) {
            if ($request->sortBy === 'title') {
                $products->orderBy('title', 'ASC');
            } elseif ($request->sortBy === 'price') {
                $products->orderBy('price', 'ASC');
            }
        }

        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        if ($request->filled('show')) {
            $products = $products->paginate((int) $request->show);
        } else {
            $products = $products->get();
        }

        return view('frontend.pages.urun-listesi', compact('products', 'recent_products', 'seo'));
    }

    public function productFilter(Request $request)
    {
        $data = $request->all();

        $showURL = !empty($data['show']) ? '&show=' . $data['show'] : '';
        $sortByURL = !empty($data['sortBy']) ? '&sortBy=' . $data['sortBy'] : '';
        $catURL = !empty($data['category']) ? '&category=' . implode(',', $data['category']) : '';
        $brandURL = !empty($data['brand']) ? '&brand=' . implode(',', $data['brand']) : '';
        $priceRangeURL = !empty($data['price_range']) ? '&price=' . $data['price_range'] : '';

        $queryString = $catURL . $brandURL . $priceRangeURL . $showURL . $sortByURL;

        if ($request->is('e-shop.loc/product-grids')) {
            return redirect()->route('product-grids', $queryString);
        }

        return redirect()->route('product-lists', $queryString);
    }

    public function productCat(Request $request)
    {
        $category = Category::getProductByCat($request->slug_tr);
        abort_if(!$category, 404);

        $seo = $this->getSeo();

        return view('frontend.pages.product-lists', [
            'products' => $category->products,
            'product' => $category,
            'url_slug' => $category->slug_tr,
            'seo' => $seo,
        ]);
    }

    public function productCatEn(Request $request)
    {
        $category = Category::getProductByCatEn($request->slug_en);
        abort_if(!$category, 404);

        $seo = $this->getSeo();

        return view('frontend.pages.product-lists', [
            'products' => $category->products,
            'product' => $category,
            'url_slug' => $category->slug_en,
            'seo' => $seo,
        ]);
    }

    public function productCatRu(Request $request)
    {
        $category = Category::getProductByCatRu($request->slug_ru);
        abort_if(!$category, 404);

        $seo = $this->getSeo();

        return view('frontend.pages.product-lists', [
            'products' => $category->products,
            'product' => $category,
            'url_slug' => $category->slug_ru,
            'seo' => $seo,
        ]);
    }

    public function productCatAr(Request $request)
    {
        $category = Category::getProductByCatAr($request->slug_ar);
        abort_if(!$category, 404);

        $seo = $this->getSeo();

        return view('frontend.pages.product-lists', [
            'products' => $category->products,
            'product' => $category,
            'url_slug' => $category->slug_ar,
            'seo' => $seo,
        ]);
    }

    public function productSubCat(Request $request)
    {
        $category = Category::getProductBySubCat($request->sub_slug);
        abort_if(!$category, 404);

        $seo = $this->getSeo();
        $recent_products = Product::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $products = $category->sub_products;

        if ($request->is('e-shop.loc/product-grids')) {
            return view('frontend.pages.product-grids', compact('products', 'recent_products', 'seo'));
        }

        return view('frontend.pages.product-lists', compact('products', 'recent_products', 'seo'));
    }

    /* =========================================================================
       BLOG LİSTELEME, DETAY, ARAMA, KATEGORİ VE ETİKETLER
       ========================================================================= */

    public function blog(Request $request)
    {
        $seo = $this->getSeo();
        $post = Post::where('status', 'active');

        if ($request->filled('category')) {
            $slugs = explode(',', $request->category);
            $cat_ids = PostCategory::whereIn('slug', $slugs)->pluck('id')->toArray();
            $post->whereIn('post_cat_id', $cat_ids);
        }

        if ($request->filled('tag')) {
            $slugs = explode(',', $request->tag);
            $tag_ids = PostTag::whereIn('slug', $slugs)->pluck('id')->toArray();
            $post->whereIn('post_tag_id', $tag_ids);
        }

        $perPage = $request->filled('show') ? (int) $request->show : 9;
        $posts = $post->orderBy('id', 'DESC')->paginate($perPage);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'seo', 'recent_posts'));
    }

    public function blogDetail(string $locale, $slug_en)
    {
        $seo = $this->getSeo();
        $post = Post::getPostBySlugEn($slug_en);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog-detail', compact('post', 'seo', 'recent_posts', 'locale'));
    }

    public function blogDetay(string $locale, $slug_tr)
    {
        $seo = $this->getSeo();
        $post = Post::getPostBySlugTr($slug_tr);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog-detail', compact('post', 'seo', 'recent_posts', 'locale'));
    }

    public function blogDetailRu(string $locale, $slug_ru)
    {
        $seo = $this->getSeo();
        $post = Post::getPostBySlugRu($slug_ru);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog-detail', compact('post', 'seo', 'recent_posts', 'locale'));
    }

    public function blogDetailAr(string $locale, $slug_ar)
    {
        $seo = $this->getSeo();
        $post = Post::getPostBySlugAr($slug_ar);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog-detail', compact('post', 'seo', 'recent_posts', 'locale'));
    }

    public function blogSearch(Request $request)
    {
        $seo = $this->getSeo();
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $term = '%' . $request->search . '%';

        $posts = Post::where('status', 'active')
            ->where(function ($query) use ($term) {
                $query->where('title_tr', 'like', $term)
                    ->orWhere('quote_tr', 'like', $term)
                    ->orWhere('summary_tr', 'like', $term)
                    ->orWhere('description_tr', 'like', $term)
                    ->orWhere('slug_tr', 'like', $term);
            })
            ->orderBy('id', 'DESC')
            ->paginate(8);

        return view('frontend.pages.blog', compact('posts', 'seo', 'recent_posts'));
    }

    public function blogSearchEn(Request $request)
    {
        $seo = $this->getSeo();
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $term = '%' . $request->search . '%';

        $posts = Post::where('status', 'active')
            ->where(function ($query) use ($term) {
                $query->where('title_en', 'like', $term)
                    ->orWhere('quote_en', 'like', $term)
                    ->orWhere('summary_en', 'like', $term)
                    ->orWhere('description_en', 'like', $term)
                    ->orWhere('slug_en', 'like', $term);
            })
            ->orderBy('id', 'DESC')
            ->paginate(8);

        return view('frontend.pages.blog', compact('posts', 'seo', 'recent_posts'));
    }

    public function blogSearchRU(Request $request)
    {
        $seo = $this->getSeo();
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $term = '%' . $request->search . '%';

        $posts = Post::where('status', 'active')
            ->where(function ($query) use ($term) {
                $query->where('title_ru', 'like', $term)
                    ->orWhere('quote_ru', 'like', $term)
                    ->orWhere('summary_ru', 'like', $term)
                    ->orWhere('description_ru', 'like', $term)
                    ->orWhere('slug_ru', 'like', $term);
            })
            ->orderBy('id', 'DESC')
            ->paginate(8);

        return view('frontend.pages.blog', compact('posts', 'seo', 'recent_posts'));
    }

    public function blogSearchAr(Request $request)
    {
        $seo = $this->getSeo();
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();
        $term = '%' . $request->search . '%';

        $posts = Post::where('status', 'active')
            ->where(function ($query) use ($term) {
                $query->where('title_ar', 'like', $term)
                    ->orWhere('quote_ar', 'like', $term)
                    ->orWhere('summary_ar', 'like', $term)
                    ->orWhere('description_ar', 'like', $term)
                    ->orWhere('slug_ar', 'like', $term);
            })
            ->orderBy('id', 'DESC')
            ->paginate(8);

        return view('frontend.pages.blog', compact('posts', 'seo', 'recent_posts'));
    }

    public function blogFilter(Request $request)
    {
        $data = $request->all();
        $catURL = !empty($data['category']) ? '&category=' . implode(',', $data['category']) : '';
        $tagURL = !empty($data['tag']) ? '&tag=' . implode(',', $data['tag']) : '';

        return redirect()->route('blog', $catURL . $tagURL);
    }

    // Blog Kategorileri
    public function blogByCategory(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $category = PostCategory::getBlogByCategoryEN($request->slug_en);
        abort_if(!$category, 404);

        $posts = $category->post;
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    public function blogByCategoryTr(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $category = PostCategory::getBlogByCategoryTR($request->slug_tr);
        abort_if(!$category, 404);

        $posts = $category->post;
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    public function blogByCategoryRu(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $category = PostCategory::getBlogByCategoryRU($request->slug_ru);
        abort_if(!$category, 404);

        $posts = $category->post;
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    public function blogByCategoryAr(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $category = PostCategory::getBlogByCategoryAR($request->slug_ar);
        abort_if(!$category, 404);

        $posts = $category->post;
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    // Blog Konu Başlıkları (Etiketler)
    public function blogByTagTR(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $posts = Post::getBlogByTagTr($request->slug_tr);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    public function blogByTagEN(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $posts = Post::getBlogByTagEn($request->slug_en);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    public function blogByTagRU(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $posts = Post::getBlogByTagRu($request->slug_ru ?? $request->slug);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    public function blogByTagAR(string $locale, Request $request)
    {
        $seo = $this->getSeo();
        $posts = Post::getBlogByTagAr($request->slug_ar ?? $request->slug);
        $recent_posts = Post::where('status', 'active')->orderBy('id', 'DESC')->limit(3)->get();

        return view('frontend.pages.blog', compact('posts', 'recent_posts', 'seo', 'locale'));
    }

    /* =========================================================================
       KULLANICI İŞLEMLERİ VE BÜLTEN
       ========================================================================= */

    public function login()
    {
        return view('frontend.pages.login');
    }

    public function loginSubmit(Request $request)
    {
        $data = $request->all();

        if (Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'status' => 'active'])) {
            Session::put('user', $data['email']);
            $request->session()->flash('success', 'Successfully login');
            return redirect()->route('home');
        }

        $request->session()->flash('error', 'Invalid email and password please try again!');
        return redirect()->back();
    }

    public function logout(Request $request)
    {
        Session::forget('user');
        Auth::logout();
        $request->session()->flash('success', 'Logout successfully');
        return back();
    }

    public function register()
    {
        return view('frontend.pages.register');
    }

    public function registerSubmit(Request $request)
    {
        $request->validate([
            'name' => 'string|required|min:2',
            'email' => 'string|required|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $data = $request->all();
        $check = $this->create($data);

        if ($check) {
            Session::put('user', $data['email']);
            $request->session()->flash('success', 'Successfully registered');
            return redirect()->route('home');
        }

        $request->session()->flash('error', 'Please try again!');
        return back();
    }

    public function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'status' => 'active',
        ]);
    }

    public function showResetForm()
    {
        return view('auth.passwords.old-reset');
    }

    public function subscribe(Request $request)
    {
        if (!Newsletter::isSubscribed($request->email)) {
            Newsletter::subscribePending($request->email);

            if (Newsletter::lastActionSucceeded()) {
                $request->session()->flash('success', 'Subscribed! Please check your email');
                return redirect()->route('home');
            }

            Newsletter::getLastError();
            return back()->with('error', 'Something went wrong! please try again');
        }

        $request->session()->flash('error', 'Already Subscribed');
        return back();
    }
}
