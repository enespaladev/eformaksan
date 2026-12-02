<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Mevcut 'seos' tablosunu geçici olarak yeniden adlandır
        if (Schema::hasTable('seos')) {
            Schema::rename('seos', 'seos_old');
        }

        // 2. Yeni sadeleştirilmiş 'seos' tablosunu oluştur
        Schema::create('seos', function (Blueprint $table) {
            $table->id();
            $table->string('page_key');
            $table->string('locale', 5);
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->text('keywords')->nullable();
            $table->timestamps();

            $table->unique(['page_key', 'locale']);
        });

        // 3. Eski tablolardaki verileri yeni tabloya aktar
        $pages = [
            'anasayfa', 'kurumsal', 'urunler', 'urun_detay',
            'bayilik', 'blog', 'blog_detay', 'insan_kaynaklari', 'iletisim'
        ];

        $sources = [
            'tr' => ['table' => 'seos_old', 'suffix' => ''],
            'en' => ['table' => 'seo_en',   'suffix' => '_en'],
            'ru' => ['table' => 'seo_ru',   'suffix' => '_ru'],
            'ar' => ['table' => 'seo_ar',   'suffix' => '_ar'],
        ];

        foreach ($sources as $locale => $info) {
            if (!Schema::hasTable($info['table'])) {
                continue;
            }

            $oldRow = DB::table($info['table'])->orderByDesc('id')->first();
            if (!$oldRow) {
                continue;
            }

            $oldData = (array) $oldRow;
            $suffix = $info['suffix'];

            foreach ($pages as $page) {
                $title = $oldData["{$page}_title{$suffix}"] ?? null;
                $desc  = $oldData["{$page}_description{$suffix}"] ?? null;
                $keyw  = $oldData["{$page}_keywords{$suffix}"] ?? null;

                if ($title || $desc || $keyw) {
                    DB::table('seos')->insert([
                        'page_key'    => $page,
                        'locale'      => $locale,
                        'title'       => $title,
                        'description' => $desc,
                        'keywords'    => $keyw,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('seos');
        if (Schema::hasTable('seos_old')) {
            Schema::rename('seos_old', 'seos');
        }
    }
};
