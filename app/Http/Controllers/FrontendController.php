<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Post;
use App\Models\Cart;
use App\Models\Brand;
use App\Models\Teklif;
use App\Models\Settings;
use App\Models\Seo;
use App\Models\Seo_en;
use App\Models\Seo_ru;
use App\Models\Seo_ar;
use App\Models\MailSetting;
use App\Mail\TeklifMail;
use App\User;
use Auth;
use Session;
use Newsletter;
use DB;
use Hash;
use Mail;
use App;
use Config;
use Redirect;   
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class FrontendController extends Controller
{

    public function index(Request $request){
        return redirect()->route($request->user()->role);
    }

    public function test(){
        return view('frontend.pages.test');
    }
    
    public function gizlilik(){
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
                    Verilerinizin işlenmesi ve kullanımı, mevcut talebinizi karşılamak için işlemenin gerekli olması halinde bunun yapılabilmesine imkan sağlayan yasa hükümlerinin ve/veya Henkel’in meşru menfaatinin oluşturduğu zemin doğrultusunda gerçekleştirilmektedir.
                    Herhangi bir açık rıza beyanı vasıtasıyla daha uzun bir süre için onay vermediğiniz durumda, verileri yalnızca yukarıda verilen hedefi gerçekleştirmek için gerekli süre ya da herhangi bir yasal saklama zorunluluğunun gerektirdiği dönem boyunca saklayacağız.",
            ],
            [
                'title' => "4.Çerezler (Cookie'ler), Pikseller, ve benzer teknolojiler",
                'content' => "Bu web sitesi, çerezleri ve benzeri teknolojileri kullanmaktadır. Çerezler, web sitemizi kullanmak için gerekli olan ve tarayıcınız tarafından sabit diskinize geçici olarak depolanan küçük veri birimleridir. Bir çerez genellikle, rastgele şekilde oluşturulmuş bir sayıdan oluşan ve cihazınıza depolanan benzersiz bir tanımlayıcı içerir. Bu tanımlayıcıların bazıları web sitesi oturumunuz sona erdiğinde geçerliliğini yitirirken, bazıları ise daha uzun süreler boyunca cihazınızda kalabilir. Teknik açıdan gerekli çerezler otomatik olarak kullanılacaktır. Diğer çerezler (ya da benzeri teknolojiler) yalnızca ön onayınız üzerine uygulanacaktır.
                Farklı türde çerezler bulunmaktadır. Birinci taraf çerezleri, ziyaret edilen web sitesi tarafından yerleştirilir ve yalnızca o web sitesi tarafından okunabilir. Üçüncü taraf çerezleri ise, kullandığımız çeşitli servisler için hizmet aldığımız diğer kuruluşlar tarafından yerleştirilmektedir. Buna örnek olarak, web sitemizde beğenilen ya da beğenilmeyen içerikleri tespit edebilmek amacıyla bizim adımıza çerezler yerleştiren harici analitik hizmeti sağlayıcıları kullanıyoruz. Buna ek olarak, ziyaret ettiğiniz web sitesi, örneğin, YouTube gibi bir kaynaktan alınmış gömülü bir içerik barındırabilir ve çerezler bu kaynak tarafından da yerleştirilebilir.
                Bir piksel genellikle, içerik kişiselleştirme ya da tarayıcı deneyimini daha etkili ve kolay hâle getirme amacı doğrultusunda bir web sitesine yerleştirilen ve IP adresi, tarayıcı türü, erişim zamanı ya da önceden ayarlanan çerezler gibi belirli verileri toplayan yalnızca 1 piksel x 1 piksel ölçülerindeki şeffaf bir görseldir. Piksellerin çerezleri oluşturup yönetmesi nedeniyle sıklıkla çerezlerle birlikte kullanılırlar.
                Web sitesi, onay vermeniz halinde cihazın işletim sistemi, tarayıcısı, yüklü yazı tipleri, IP adresi, eklentileri ve daha detaylı bilgileri toplayacaktır. Bu sayede cihaz, kullanıcıya ilişkin pazarlama amaçları doğrultusunda yeniden tanınabilir.
                ",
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
                    Kanun kapsamında, kişisel verilerinizle ilgili her türlü talep, şikâyet ve önerilerinizi, kimliğinizi tevsik edici belgeler ve talebinizi içere n dilekçeniz ile aşağıdaki adresimize ulaştırabilir veya güvenli elektronik imza kullanmak suretiyle şirketimizin info@eformaksan.com kayıtlı elektronik posta adresine gönderebilirsiniz.
                ",
            ],
            [
                'title' => "6.Politika Değişiklikleri",
                'content' => "Bu gizlilik politikasını zaman zaman güncelleyebiliriz. Önemli değişiklikler olması durumunda, sitemizde bir bildirim yayınlayacağız ve gerekirse sizinle e-posta yoluyla iletişime geçeceğiz.",
            ],
        ];

        foreach($sections as $section){
            // dd($section->title);
        }

        // dd($sections);

        return view('frontend.pages.gizlilik', compact('sections'));
    }

    public function home(){
        //dd(App::getLocale());

        $posts=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        $banners=Banner::where('status','active')->limit(3)->orderBy('id','DESC')->get();
        // return $banner;
        $products=Product::where('status','active')->orderBy('id','DESC')->limit(8)->get();
        $category_tr=Category::where('status','active')->where('is_parent',1)->orderBy('title_tr','ASC')->get();
        $category_en=Category::where('status','active')->where('is_parent',1)->orderBy('title_en','ASC')->get();
        $category_ru=Category::where('status','active')->where('is_parent',1)->orderBy('title_ru','ASC')->get();
        $category_ar=Category::where('status','active')->where('is_parent',1)->orderBy('title_ar','ASC')->get();
        
        $seo=Seo::orderBy('id', 'DESC')->get();
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        

        //dd($seo);
        // return $category;
        return view('frontend.index')
                ->with('posts',$posts)
                ->with('banners',$banners)
                ->with('product_lists',$products)
                ->with('category_lists',$category_tr)
                ->with('seo', $seo)
                ->with('seo_en', $seo_en)
                ->with('seo_ru', $seo_ru)
                ->with('seo_ar', $seo_ar);
    }

    public function kurumsal(){
        $seo=Seo::orderBy('id', 'DESC')->get();
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        return view('frontend.pages.kurumsal')
        ->with('seo', $seo)
        ->with('seo_en', $seo_en)
        ->with('seo_ru', $seo_ru)
        ->with('seo_ar', $seo_ar);
    }

    public function iletisim(){
        return view('frontend.pages.iletisim');
    }

    public function insankaynaklari(){
        return view('frontend.pages.ik');
    }
    
    public function bayilik(){
       
        return view('frontend.pages.bayilik');
    }

   public function productDetail(string $locale, $slug){
        $urun_detay= Product::getProductBySlug($slug);
        $seo=Seo::orderBy('id', 'DESC')->get();
        if($urun_detay){
            return view('frontend.pages.urun_detay')
            ->with('urun_detay',$urun_detay)
            ->with('locale', $locale)
            ->with('seo', $seo);
        }
        else{
            $products=Product::query();         
            $seo=Seo::orderBy('id', 'DESC')->get();
            return view('frontend.pages.urun-listesi')
            ->with('products',$products)
            ->with('seo', $seo);
        }
    }

    public function productDetailEn(string $locale, $slug_en) 
    {
        $urun_detay = Product::getProductBySlugEn($slug_en);
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        if($urun_detay){
            return view('frontend.pages.urun_detay')
            ->with('urun_detay',$urun_detay)
            ->with('locale', $locale)
            ->with('seo_en', $seo_en);
        }
        else{
            $products=Product::query();         
            $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
            return view('frontend.pages.urun-listesi')
            ->with('products',$products)
            ->with('seo_en', $seo_en);
        }
    }
    
    public function productDetailRu(string $locale, $slug_ru) 
    {
        $urun_detay = Product::getProductBySlugRu($slug_ru);
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        if($urun_detay){
            return view('frontend.pages.urun_detay')
            ->with('urun_detay',$urun_detay)
            ->with('locale', $locale)
            ->with('seo_ru', $seo_ru);
        }
        else{
            $products=Product::query();         
            $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
            
            return view('frontend.pages.urun-listesi')
            ->with('products',$products)
            ->with('seo_ru', $seo_ru);
        }
    }
    
    public function productDetailAr(string $locale, $slug_ar) 
    {
        $urun_detay = Product::getProductBySlugAr($slug_ar);
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        if($urun_detay){
            return view('frontend.pages.urun_detay')
            ->with('urun_detay',$urun_detay)
            ->with('locale', $locale)
            ->with('seo_ar', $seo_ar);
        }
        else{
            $products=Product::query();         
            $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
            return view('frontend.pages.urun-listesi')
            ->with('products',$products)
            ->with('seo_ar', $seo_ar);
        }
    }
    
    public function teklif(Request $request)
    {
        $requestData = $request->all();
        $mail_settings = MailSetting::first();

        $telefon = $requestData['telefon2'];

        $telefon = str_replace("/s+/","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace(" ","",$telefon);
        $telefon = str_replace("/s/g","",$telefon);
        $telefon = str_replace("/s+/g","",$telefon);		
        $telefon = trim($telefon);

        $ip = $request->getClientIp();
        $data = \Location::get($ip);

        $details = [
            'name' => $request->ad_soyad,
            'email'=> $request->e_posta,
            'phone'=> $request->telefon,
            'product_name'=> $request->urun_adi,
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

    public function productGrids(){
        $products=Product::query();

        if(!empty($_GET['category'])){
            $slug=explode(',',$_GET['category']);
            // dd($slug);
            $cat_ids=Category::select('id')->whereIn('slug',$slug)->pluck('id')->toArray();
            // dd($cat_ids);
            $products->whereIn('cat_id',$cat_ids);
            // return $products;
        }
        if(!empty($_GET['brand'])){
            $slugs=explode(',',$_GET['brand']);
            $brand_ids=Brand::select('id')->whereIn('slug',$slugs)->pluck('id')->toArray();
            return $brand_ids;
            $products->whereIn('brand_id',$brand_ids);
        }
        if(!empty($_GET['sortBy'])){
            if($_GET['sortBy']=='title'){
                $products=$products->where('status','active')->orderBy('title','ASC');
            }
            if($_GET['sortBy']=='price'){
                $products=$products->orderBy('price','ASC');
            }
        }

        if(!empty($_GET['price'])){
            $price=explode('-',$_GET['price']);
            // return $price;
            // if(isset($price[0]) && is_numeric($price[0])) $price[0]=floor(Helper::base_amount($price[0]));
            // if(isset($price[1]) && is_numeric($price[1])) $price[1]=ceil(Helper::base_amount($price[1]));

            $products->whereBetween('price',$price);
        }

        $recent_products=Product::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        // Sort by number
        if(!empty($_GET['show'])){
            $products=$products->where('status','active')->paginate($_GET['show']);
        }
        else{
            $products=$products->where('status','active')->paginate(9);
        }
        // Sort by name , price, category


        return view('frontend.pages.product-grids')->with('products',$products)->with('recent_products',$recent_products);
    }

    public function productLists(){
        $products=Product::query();         
        // dd($products);
        $seo=Seo::orderBy('id', 'DESC')->get();
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();

     
        if(!empty($_GET['category'])){
            $slug=explode(',',$_GET['category']);
            // dd($slug);
            $cat_ids=Category::select('id')->whereIn('slug',$slug)->pluck('id')->toArray();
            // dd($cat_ids);
            $products->whereIn('cat_id',$cat_ids)->paginate;
            // return $products;
        }

        if(!empty($_GET['brand'])){
            $slugs=explode(',',$_GET['brand']);
            $brand_ids=Brand::select('id')->whereIn('slug',$slugs)->pluck('id')->toArray();
            return $brand_ids;
            $products->whereIn('brand_id',$brand_ids);
        }

        if(!empty($_GET['sortBy'])){
            if($_GET['sortBy']=='title'){
                $products=$products->where('status','active')->orderBy('title','ASC');
            }
            if($_GET['sortBy']=='price'){
                $products=$products->orderBy('price','ASC');
            }
        }

        $recent_products=Product::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        // Sort by number
        if(!empty($_GET['show'])){
            $products=$products->where('status','active')->paginate($_GET['show']);
        }
        else{
            $products=$products->where('status','active')->get();
        }
        // Sort by name , price, category

        return view('frontend.pages.urun-listesi')
        ->with('products',$products)
        ->with('recent_products',$recent_products)
        ->with('seo', $seo)
        ->with('seo_en', $seo_en)
        ->with('seo_ru', $seo_ru)
        ->with('seo_ar', $seo_ar);
    }

    public function productFilter(Request $request){
            $data= $request->all();
            // return $data;
            $showURL="";
            if(!empty($data['show'])){
                $showURL .='&show='.$data['show'];
            }

            $sortByURL='';
            if(!empty($data['sortBy'])){
                $sortByURL .='&sortBy='.$data['sortBy'];
            }

            $catURL="";
            if(!empty($data['category'])){
                foreach($data['category'] as $category){
                    if(empty($catURL)){
                        $catURL .='&category='.$category;
                    }
                    else{
                        $catURL .=','.$category;
                    }
                }
            }

            $brandURL="";
            if(!empty($data['brand'])){
                foreach($data['brand'] as $brand){
                    if(empty($brandURL)){
                        $brandURL .='&brand='.$brand;
                    }
                    else{
                        $brandURL .=','.$brand;
                    }
                }
            }
            // return $brandURL;

            $priceRangeURL="";
            if(!empty($data['price_range'])){
                $priceRangeURL .='&price='.$data['price_range'];
            }
            if(request()->is('e-shop.loc/product-grids')){
                return redirect()->route('product-grids',$catURL.$brandURL.$priceRangeURL.$showURL.$sortByURL);
            }
            else{
                return redirect()->route('product-lists',$catURL.$brandURL.$priceRangeURL.$showURL.$sortByURL);
            }
    }

     public function productCat(Request $request){
        $products=Category::getProductByCat($request->slug_tr);
        $url_slugtr = $products->slug_tr;

        $seo=Seo::orderBy('id', 'DESC')->get();
        return view('frontend.pages.product-lists')
        ->with('products',$products->products)
        ->with('product',$products)
        ->with('url_slug',$url_slugtr)
        ->with('seo', $seo);
    }

    public function productCatEn(Request $request){
        $products=Category::getProductByCatEn($request->slug_en);
        $url_slugen = $products->slug_en;
        
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        return view('frontend.pages.product-lists')
        ->with('products',$products->products)
        ->with('product',$products)
        ->with('url_slug',$url_slugen)
        ->with('seo', $seo_en);
    }
    
    public function productCatRu(Request $request){
        $products=Category::getProductByCatRu($request->slug_ru);
        $url_slugru = $products->slug_ru;

        $seo_ru=Seo_ru::orderBy('id', 'DESC')->limit(1)->get();
        return view('frontend.pages.product-lists')
        ->with('products',$products->products)
        ->with('product',$products)
        ->with('url_slug',$url_slugru)
        ->with('seo', $seo_ru);
    }

    public function productCatAr(Request $request){
        $products=Category::getProductByCatAr($request->slug_ar);
        $url_slugar = $products->slug_ar;

        $seo_ar=Seo_ar::orderBy('id', 'DESC')->limit(1)->get();
        return view('frontend.pages.product-lists')
        ->with('products',$products->products)
        ->with('product',$products)
        ->with('url_slug',$url_slugar)
        ->with('seo', $seo_ar);
    }
    
    public function productSubCat(Request $request){
        $products=Category::getProductBySubCat($request->sub_slug);
        // return $products;
        $recent_products=Product::where('status','active')->orderBy('id','DESC')->limit(3)->get();

        if(request()->is('e-shop.loc/product-grids')){
            return view('frontend.pages.product-grids')->with('products',$products->sub_products)->with('recent_products',$recent_products);
        }
        else{
            return view('frontend.pages.product-lists')->with('products',$products->sub_products)->with('recent_products',$recent_products);
        }

    }

    public function blog(){
        $post=Post::query();

        $seo=Seo::orderBy('id', 'DESC')->get();
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();

        if(!empty($_GET['category'])){
            $slug=explode(',',$_GET['category']);
            // dd($slug);
            $cat_ids=PostCategory::select('id')->whereIn('slug',$slug)->pluck('id')->toArray();
            return $cat_ids;
            $post->whereIn('post_cat_id',$cat_ids);
            // return $post;
        }
        if(!empty($_GET['tag'])){
            $slug=explode(',',$_GET['tag']);
            // dd($slug);
            $tag_ids=PostTag::select('id')->whereIn('slug',$slug)->pluck('id')->toArray();
            // return $tag_ids;
            $post->where('post_tag_id',$tag_ids);
            // return $post;
        }

        if(!empty($_GET['show'])){
            $post=$post->where('status','active')->orderBy('id','DESC')->paginate($_GET['show']);
        }
        else{
            $post=$post->where('status','active')->orderBy('id','DESC')->paginate(9);
        }
        // $post=Post::where('status','active')->paginate(8);
        //dd($post);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')
        ->with('posts',$post)
        ->with('seo', $seo)
        ->with('seo_en', $seo_en)
        ->with('seo_ru', $seo_ru)
        ->with('seo_ar', $seo_ar)
        ->with('recent_posts',$rcnt_post);
    }

    public function blogDetail(string $locale,$slug_en){
       
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
     
        $post_en=Post::getPostBySlugEn($slug_en);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        // return $post;
        return view('frontend.pages.blog-detail')
        ->with('post',$post_en)
        ->with('seo', $seo_en)
        ->with('recent_posts',$rcnt_post)
        ->with('locale', $locale);
    }

    public function blogDetay(string $locale,$slug_tr){
        $post_tr=Post::getPostBySlugTr($slug_tr);
        $seo=Seo::orderBy('id', 'DESC')->get();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        // return $post;
        return view('frontend.pages.blog-detail')
        ->with('post',$post_tr)
        ->with('recent_posts',$rcnt_post)
        ->with('seo', $seo)
        ->with('locale', $locale);
    }

    public function blogDetailRu(string $locale,$slug_ru){
        $post_ru=Post::getPostBySlugRu($slug_ru);
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();

        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        // return $post;
        return view('frontend.pages.blog-detail')
        ->with('post',$post_ru)
        ->with('recent_posts',$rcnt_post)
        ->with('seo', $seo_ru)
        ->with('locale', $locale);
    }

    public function blogDetailAr(string $locale,$slug_ar){
        $post_ar=Post::getPostBySlugAr($slug_ar);
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        // return $post;
        return view('frontend.pages.blog-detail')
        ->with('post',$post_ar)
        ->with('recent_posts',$rcnt_post)
        ->with('seo', $seo_ar)
        ->with('locale', $locale);
        
    }

    public function blogSearch(Request $request){
        $seo=Seo::orderBy('id', 'DESC')->get();
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        $posts=Post::orwhere('title_tr','like','%'.$request->search.'%')
            ->orwhere('quote_tr','like','%'.$request->search.'%')
            ->orwhere('summary_tr','like','%'.$request->search.'%')
            ->orwhere('description_tr','like','%'.$request->search.'%')
            ->orwhere('slug_tr','like','%'.$request->search.'%')
            ->orderBy('id','DESC')
            ->paginate(8);
        return view('frontend.pages.blog')
        ->with('posts',$posts)
        ->with('seo', $seo)
        ->with('recent_posts',$rcnt_post);
    }
    
    public function blogSearchEn(Request $request){
        $seo_en=Seo_en::orderBy('id', 'DESC')->get();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        $posts=Post::orwhere('title_en','like','%'.$request->search.'%')
            ->orwhere('quote_en','like','%'.$request->search.'%')
            ->orwhere('summary_en','like','%'.$request->search.'%')
            ->orwhere('description_en','like','%'.$request->search.'%')
            ->orwhere('slug_en','like','%'.$request->search.'%')
            ->orderBy('id','DESC')
            ->paginate(8);
        return view('frontend.pages.blog')
        ->with('posts',$posts)
        ->with('seo_en', $seo_en)
        ->with('recent_posts',$rcnt_post);
    }
   
    public function blogSearchRU(Request $request){
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        $posts=Post::orwhere('title_ru','like','%'.$request->search.'%')
            ->orwhere('quote_ru','like','%'.$request->search.'%')
            ->orwhere('summary_ru','like','%'.$request->search.'%')
            ->orwhere('description_ru','like','%'.$request->search.'%')
            ->orwhere('slug_ru','like','%'.$request->search.'%')
            ->orderBy('id','DESC')
            ->paginate(8);
        return view('frontend.pages.blog')
        ->with('posts',$posts)
        ->with('seo_ru', $seo_ru)
        ->with('recent_posts',$rcnt_post);
    }
    public function blogSearchAr(Request $request){
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        $posts=Post::orwhere('title_ar','like','%'.$request->search.'%')
            ->orwhere('quote_ar','like','%'.$request->search.'%')
            ->orwhere('summary_ar','like','%'.$request->search.'%')
            ->orwhere('description_ar','like','%'.$request->search.'%')
            ->orwhere('slug_ar','like','%'.$request->search.'%')
            ->orderBy('id','DESC')
            ->paginate(8);
        return view('frontend.pages.blog')
        ->with('posts',$posts)
        ->with('seo_ar', $seo_ar)
        ->with('recent_posts',$rcnt_post);
    }
    
    public function blogFilter(Request $request){
        $data=$request->all();
        // return $data;
        $catURL="";
        if(!empty($data['category'])){
            foreach($data['category'] as $category){
                if(empty($catURL)){
                    $catURL .='&category='.$category;
                }
                else{
                    $catURL .=','.$category;
                }
            }
        }

        $tagURL="";
        if(!empty($data['tag'])){
            foreach($data['tag'] as $tag){
                if(empty($tagURL)){
                    $tagURL .='&tag='.$tag;
                }
                else{
                    $tagURL .=','.$tag;
                }
            }
        }
        // return $tagURL;
            // return $catURL;
        return redirect()->route('blog',$catURL.$tagURL);
    }

    //? Blog Kategorileri 
    public function blogByCategory(string $locale,Request $request){
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        $post=PostCategory::getBlogByCategoryEN($request->slug_en);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        
        return view('frontend.pages.blog')
        ->with('posts',$post->post)
        ->with('recent_posts',$rcnt_post)        
        ->with('seo_en', $seo_en)
        ->with('locale', $locale);
    }

    public function blogByCategoryTr(string $locale, Request $request){
        $seo=Seo::orderBy('id', 'DESC')->get();
        $post = PostCategory::getBlogByCategoryTR($request->slug_tr);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        
        return view('frontend.pages.blog')
        ->with('posts',$post->post)
        ->with('recent_posts',$rcnt_post)
        ->with('seo', $seo)
        ->with('locale', $locale);
    }
    
    public function blogByCategoryRu(string $locale, Request $request){
        $seo_ru=Seo_ru::orderBy('id', 'DESC')->get();
        $post = PostCategory::getBlogByCategoryRU($request->slug_ru);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        
        return view('frontend.pages.blog')
        ->with('posts',$post->post)
        ->with('recent_posts',$rcnt_post)
        ->with('seo_ru', $seo_ru)
        ->with('locale', $locale);
    }
    
    public function blogByCategoryAr(string $locale, Request $request){
        $seo_ar=Seo_ar::orderBy('id', 'DESC')->get();
        $post = PostCategory::getBlogByCategoryAR($request->slug_ar);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        
        return view('frontend.pages.blog')
        ->with('posts',$post->post)
        ->with('recent_posts',$rcnt_post)
        ->with('seo_ar', $seo_ar)
        ->with('locale', $locale);
    }


    //! Blog Konu Başlıkları
    public function blogByTagTR(string $locale,Request $request){
        $seo=Seo::orderBy('id', 'DESC')->get();
        $post=Post::getBlogByTagTr($request->slug_tr);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')
        ->with('posts',$post)
        ->with('recent_posts',$rcnt_post)
        ->with('seo', $seo)
        ->with('locale', $locale);
    }
    public function blogByTagEN(string $locale,Request $request){
        $seo_en=Seo_en::orderBy('id', 'DESC')->limit(1)->get();
        $post=Post::getBlogByTagEn($request->slug_en);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')
        ->with('posts',$post)
        ->with('recent_posts',$rcnt_post)
        ->with('seo_en', $seo_en)
        ->with('locale', $locale);
    }
    public function blogByTagRU(string $locale,Request $request){
        $post=Post::getBlogByTagRu($request->slug);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')
        ->with('posts',$post)->with('recent_posts',$rcnt_post)
        ->with('locale', $locale);
    }
    public function blogByTagAR(string $locale,Request $request){
        $post=Post::getBlogByTagAr($request->slug);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')
        ->with('posts',$post)->with('recent_posts',$rcnt_post)
        ->with('locale', $locale);
    }

    // Login
    public function login(){
        return view('frontend.pages.login');
    }
    
    public function loginSubmit(Request $request){
        $data= $request->all();
        if(Auth::attempt(['email' => $data['email'], 'password' => $data['password'],'status'=>'active'])){
            Session::put('user',$data['email']);
            request()->session()->flash('success','Successfully login');
            return redirect()->route('home');
        }
        else{
            request()->session()->flash('error','Invalid email and password pleas try again!');
            return redirect()->back();
        }
    }

    public function logout(){
        Session::forget('user');
        Auth::logout();
        request()->session()->flash('success','Logout successfully');
        return back();
    }

    public function register(){
        return view('frontend.pages.register');
    }
    public function registerSubmit(Request $request){
        // return $request->all();
        $this->validate($request,[
            'name'=>'string|required|min:2',
            'email'=>'string|required|unique:users,email',
            'password'=>'required|min:6|confirmed',
        ]);
        $data=$request->all();
        // dd($data);
        $check=$this->create($data);
        Session::put('user',$data['email']);
        if($check){
            request()->session()->flash('success','Successfully registered');
            return redirect()->route('home');
        }
        else{
            request()->session()->flash('error','Please try again!');
            return back();
        }
    }
    public function create(array $data){
        return User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
            'status'=>'active'
            ]);
    }
    // Reset password
    public function showResetForm(){
        return view('auth.passwords.old-reset');
    }

    public function subscribe(Request $request){
        if(! Newsletter::isSubscribed($request->email)){
                Newsletter::subscribePending($request->email);
                if(Newsletter::lastActionSucceeded()){
                    request()->session()->flash('success','Subscribed! Please check your email');
                    return redirect()->route('home');
                }
                else{
                    Newsletter::getLastError();
                    return back()->with('error','Something went wrong! please try again');
                }
            }
            else{
                request()->session()->flash('error','Already Subscribed');
                return back();
            }
    }

}
