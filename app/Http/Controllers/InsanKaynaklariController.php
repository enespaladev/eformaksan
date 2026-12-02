<?php

namespace App\Http\Controllers;

use App\Mail\InsanKaynaklariMail;
use App\Models\InsanKaynaklari;
use App\Models\MailSetting;
use App\Models\Seo;
use App\Models\Seo_ar;
use App\Models\Seo_en;
use App\Models\Seo_ru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use RealRashid\SweetAlert\Facades\Alert;

class InsanKaynaklariController extends Controller
{
    /**
     * Başvuruları en yeniden en eskiye doğru listeler.
     */
    public function index()
    {
        $ik = InsanKaynaklari::latest()->get();
        return view('backend.ik.index', compact('ik'));
    }

    /**
     * Kariyer başvuru sayfasını gösterir.
     */
    public function create()
    {
        $seo    = Seo::orderBy('id', 'DESC')->get();
        return view('frontend.pages.ik', compact('seo'));
    }

    /**
     * Yeni iş başvurusunu kaydeder.
     */
    public function store(Request $request)
    {
        return $this->handleApplication($request, false);
    }

    /**
     * Alternatif başvuru formu (CV zorunlu & telefon2 kontrollü).
     */
    public function message(Request $request)
    {
        return $this->handleApplication($request, true);
    }

    /**
     * store ve message metodlarının ortak başvuru işleme mantığı.
     */
    private function handleApplication(Request $request, bool $requireCv = false)
    {
        $locale = App::getLocale();
        $messages = $this->getLocaleMessages($locale);

        // 1. Zorunlu Alan ve Format Kontrolleri (Dosya yüklemeden ÖNCE yapılır)
        if ($requireCv && !$request->hasFile('attachment')) {
            Alert::warning($messages['error_title'], $messages['cv_required']);
            return back()->withInput();
        }

        if (blank($request->ad_soyad)) {
            Alert::warning($messages['error_title'], $messages['name_required']);
            return back()->withInput();
        }

        if (blank($request->e_posta) || !filter_var($request->e_posta, FILTER_VALIDATE_EMAIL)) {
            Alert::warning($messages['error_title'], $messages['email_required']);
            return back()->withInput();
        }

        $rawPhone = $requireCv ? ($request->telefon2 ?? $request->telefon) : $request->telefon;
        $cleanPhone = preg_replace('/\s+/u', '', (string) $rawPhone);

        if (blank($cleanPhone) || mb_strlen($cleanPhone) < 6) {
            Alert::warning($messages['error_title'], $messages['phone_required']);
            return back()->withInput();
        }

        if (str_contains($cleanPhone, 'X')) {
            Alert::warning($messages['error_title'], $messages['phone_format']);
            return back()->withInput();
        }

        // 2. Mail Ayarı Kontrolü
        $mailSettings = MailSetting::first();
        if (!$mailSettings || $mailSettings->status !== 'active') {
            Alert::error($messages['error_title'], $messages['system_error']);
            return back()->withInput();
        }

        // 3. Dosya Yükleme ve Güvenlik Kontrolü
        $fullFilePath = null;
        $relativeFilePath = $request->photo;

        if ($request->hasFile('attachment')) {
            $request->validate([
                'attachment' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', // Maks 5MB
            ]);

            $uploadDir = public_path('uploads');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $attachment = $request->file('attachment');
            $fileName = time() . '_' . uniqid() . '.' . $attachment->getClientOriginalExtension();
            $attachment->move($uploadDir, $fileName);

            $fullFilePath = $uploadDir . '/' . $fileName;
            // Blade'deki asset($item->photo) yapısıyla tam uyumlu göreceli yol:
            $relativeFilePath = 'uploads/' . $fileName;
        }

        // 4. Mail Gönderimi ve Veritabanı Kaydı
        $details = [
            'name'      => $request->ad_soyad,
            'email'     => $request->e_posta,
            'phone'     => $request->telefon,
            'position'  => $request->pozisyon,
            'education' => $request->ogrenim,
            'military'  => $request->askerlik,
            'birthday'  => $request->dogum_tarihi,
            'livecity'  => $request->yasadigi_yer,
            'photo'     => $relativeFilePath,
            'msg'       => $request->message,
        ];

        $requestData = $request->except(['telefon2', 'attachment']);
        $requestData['photo'] = $relativeFilePath;

        Mail::to('it@eformaksan.com')->send(new InsanKaynaklariMail($details, $fullFilePath));
        InsanKaynaklari::create($requestData);

        Alert::success($messages['success_title'], $messages['success_body']);
        return back();
    }

    /**
     * Başvuru kaydını siler (varsa sunucudaki CV dosyasını da temizler).
     */
    public function destroy($id)
    {
        $insankaynaklari = InsanKaynaklari::find($id);

        if (!$insankaynaklari) {
            request()->session()->flash('error', 'Kayıt bulunamadı!');
            return back();
        }

        if ($insankaynaklari->photo && File::exists(public_path($insankaynaklari->photo))) {
            File::delete(public_path($insankaynaklari->photo));
        }

        if ($insankaynaklari->delete()) {
            request()->session()->flash('success', 'Başarıyla Silindi');
        } else {
            request()->session()->flash('error', 'Silinemedi! Lütfen tekrar deneyin');
        }

        return back();
    }

    /**
     * Çok dilli uyarı mesajları sözlüğü.
     */
    private function getLocaleMessages(string $locale): array
    {
        $translations = [
            'tr' => [
                'error_title'    => 'Hata',
                'cv_required'    => 'Lütfen CV ekleyiniz',
                'name_required'  => 'Lütfen Ad Soyad Alanını Doldurunuz',
                'email_required' => 'Lütfen Geçerli Bir E-Posta Alanını Doldurunuz',
                'phone_required' => 'Lütfen Telefon Alanını Doldurunuz',
                'phone_format'   => 'Lütfen Telefon Formatını Doğru Giriniz',
                'system_error'   => 'Lütfen Daha Sonra Tekrar Deneyiniz',
                'success_title'  => 'Teşekkürler',
                'success_body'   => 'Mesajınız ulaştı teşekkür ederiz.',
            ],
            'en' => [
                'error_title'    => 'Error',
                'cv_required'    => 'Please add a CV',
                'name_required'  => 'Please Fill in the Name and Surname Field',
                'email_required' => 'Please Fill in a Valid E-Mail Field',
                'phone_required' => 'Please Fill in the Phone Field',
                'phone_format'   => 'Please Enter the Phone Format Correctly',
                'system_error'   => 'Please try again later',
                'success_title'  => 'Thank You',
                'success_body'   => 'Your message has been received. Thank you.',
            ],
            'ru' => [
                'error_title'    => 'Ошибка',
                'cv_required'    => 'Пожалуйста, добавьте резюме',
                'name_required'  => 'Пожалуйста, заполните поле Имя и фамилия',
                'email_required' => 'Пожалуйста, заполните поле электронной почты',
                'phone_required' => 'Пожалуйста, заполните поле телефона',
                'phone_format'   => 'Пожалуйста, правильно введите формат телефона',
                'system_error'   => 'Пожалуйста, повторите попытку позже',
                'success_title'  => 'Спасибо',
                'success_body'   => 'Ваше сообщение было получено. Спасибо.',
            ],
            'ar' => [
                'error_title'    => 'خطأ',
                'cv_required'    => 'الرجاء إضافة السيرة الذاتية',
                'name_required'  => 'يرجى ملء حقل الاسم واللقب',
                'email_required' => 'يرجى ملء حقل البريد الإلكتروني',
                'phone_required' => 'يرجى ملء حقل الهاتف',
                'phone_format'   => 'الرجاء إدخال تنسيق الهاتف بشكل صحيح',
                'system_error'   => 'يرجى المحاولة مرة أخرى لاحقاً',
                'success_title'  => 'شكراً',
                'success_body'   => 'تم استلام رسالتك بنجاح.',
            ],
        ];

        return $translations[$locale] ?? $translations['tr'];
    }
}
