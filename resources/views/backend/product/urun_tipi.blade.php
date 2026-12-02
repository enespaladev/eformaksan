<!-- Ürün Kapasiteleri -->
<div class="col-md-12">
    <div class="form-group">
        <label for="product_type">Ürün Tipleri</label>
        <select name="product_type[]" class="form-control selectpicker"
            id="product_type" multiple data-live-search="true">
            <option value="">--İşlenebilen Ürünleri Seçiniz--</option>
            <!--Fıstık-->
            <option value="">=====FISTIK KATEGORİSİ=====</option>

            <option value="fistik">Fıstık</option>
            <option value="tuzlu_fistik">Tuzlu Fıstık</option>
            <option value="kabuklu_fistik">Kabuklu Fıstık</option>
            <option value="antep_fistigi">Antep Fıstığı</option>
            <option value="soslu_fistik">Soslu Fıstık</option>
            <option value="kaplamali_fistik">Kaplamalı Fıstık</option>
            <option value="tofy_fistik">Tofy Fıstık</option>
            <option value="amigo_fistik">Amigo Fıstık</option>

            <!--Leblebi-->
            <option value="">=====LEBLEBİ KATEGORİSİ=====</option>

            <option value="leblebi">Leblebi</option>
            <option value="beyaz_leblebi">Beyaz Leblebi</option>
            <option value="sari_leblebi">Sarı Leblebi</option>
            <option value="citir_leblebi">Çıtır Leblebi</option>
            <option value="kaplamali_leblebi">Kaplamalı Leblebi</option>
            <option value="tofy_leblebi">Tofy Leblebi</option>
            <option value="soslu_leblebi">Soslu Leblebi</option>
            <option value="ham_leblebi">Ham Leblebi</option>
            <option value="tuzlu_leblebi">Tuzlu Leblebi</option>
            <option value="leblebi_sekeri">Leblebi Şekeri</option>

            <!--Çekirdek-->
            <option value="">=====ÇEKİRDEK KATEGORİSİ=====</option>

            <option value="ay_cekirdegi">Ay Çekirdeği</option>
            <option value="kabak_cekirdegi">Kabak Çekirdeği</option>

            <!--Badem-->
            <option value="">=====BADEM KATEGORİSİ=====</option>
            <option value="badem">Badem</option>
            <option value="kabuklu_badem">Kabuklu Badem</option>
            <option value="badem_sekeri">Badem Şekeri</option>

            <!--Fındık-->
            <option value="">=====FINDIK KATEGORİSİ=====</option>
            <option value="findik">Fındık</option>
            <option value="kabuklu_findik">Kabuklu Fındık</option>

            <!--Kaju-->
            <option value="">=====DİĞER ÜRÜNLER KATEGORİSİ=====</option>
            <option value="kaju">Kaju</option>
            <!--Mısır-->
            <option value="misir">Mısır</option>
            <!--Cips-->
            <option value="cips">Cips</option>
            <!--Kahve-->
            <option value="kahve">Kahve</option>
        </select>
    </div>
</div>

<!--Fıstık-->
<div class="col-md-2 d-none" id="fistik_kg">
    <div class="form-group">
        <label for="fistik-kg">Fıstık KG/H </label>
        <input id="fistik_kg" type="text" name="fistik_kg" min="0"
            placeholder="Fıstık  Kapasitesini Giriniz" value="{{ old('fistik_kg') }}"
            class="form-control">
        @error('fistik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="tuzlu_fistik_kg">
    <div class="form-group">
        <label for="tuzlu_fistik_kg">Tuzlu Fıstık KG/H </label>
        <input id="tuzlu_fistik_kg" type="text" name="tuzlu_fistik_kg"
            min="0" placeholder="Tuzlu Fıstık Kapasitesini Giriniz"
            value="{{ old('tuzlu_fistik_kg') }}" class="form-control">
        @error('tuzlu_fistik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="kabuklu_fistik_kg">
    <div class="form-group ">
        <label for="kabuklu_fistik_kg">Kabuklu Fıstık KG/H </label>
        <input id="kabuklu_fistik_kg" type="text" name="kabuklu_fistik_kg"
            min="0" placeholder="Kabuklu Fıstık Kapasitesini Giriniz"
            value="{{ old('kabuklu_fistik_kg') }}" class="form-control">
        @error('kabuklu_fistik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="antep_fistigi_kg">
    <div class="form-group">
        <label for="antep_fistigi_kg">Antep Fıstığı KG/H </label>
        <input id="antep_fistigi_kg" type="text" name="antep_fistigi_kg"
            min="0" placeholder="Antep Fıstığı Kapasitesini Giriniz"
            value="{{ old('antep_fistigi_kg') }}" class="form-control">
        @error('antep_fistigi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="soslu_fistik_kg">
    <div class="form-group">
        <label for="soslu_fistik_kg">Soslu Fıstık KG/H </label>
        <input id="soslu_fistik_kg" type="text" name="soslu_fistik_kg"
            min="0" placeholder="Soslu Fıstık Kapasitesini Giriniz"
            value="{{ old('soslu_fistik_kg') }}" class="form-control">
        @error('soslu_fistik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="kaplamali_fistik_kg">
    <div class="form-group">
        <label for="kaplamali_fistik_kg">Kaplamalı Fıstık KG/H </label>
        <input id="kaplamali_fistik_kg" type="text" name="kaplamali_fistik_kg"
            min="0" placeholder="Kaplamalı Fıstık Kapasitesini Giriniz"
            value="{{ old('kaplamali_fistik_kg') }}" class="form-control">
        @error('kaplamali_fistik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="tofy_fistik_kg">
    <div class="form-group">
        <label for="tofy_fistik_kg">Tofy Fıstık KG/H </label>
        <input id="tofy_fistik_kg" type="text" name="tofy_fistik_kg"
            min="0" placeholder="Tofy Fıstık  Kapasitesini Giriniz"
            value="{{ old('tofy_fistik_kg') }}" class="form-control">
        @error('tofy_fistik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="amigo_fistik_kg">
    <div class="form-group">
        <label for="amigo_fistik_kg">Amigo Fıstık KG/H </label>
        <input id="amigo_fistik_kg" type="text" name="amigo_fistik_kg"
            min="0" placeholder="Amigo Fıstık Kapasitesini Giriniz"
            value="{{ old('amigo_fistik_kg') }}" class="form-control">
        @error('amigo_fistik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<!--Leblebi-->
<div class="col-md-2 d-none" id="leblebi_kg">
    <div class="form-group">
        <label for="leblebi_kg">Leblebi KG/H </label>
        <input id="leblebi_kg" type="text" name="leblebi_kg" min="0"
            placeholder="Leblebi  Kapasitesini Giriniz"
            value="{{ old('leblebi_kg') }}" class="form-control">
        @error('leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="beyaz_leblebi_kg">
    <div class="form-group">
        <label for="beyaz_leblebi_kg">Beyaz Leblebi KG/H </label>
        <input id="beyaz_leblebi_kg" type="text" name="beyaz_leblebi_kg"
            min="0" placeholder="Beyaz Leblebi Kapasitesini Giriniz"
            value="{{ old('beyaz_leblebi_kg') }}" class="form-control">
        @error('beyaz_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="sari_leblebi_kg">
    <div class="form-group">
        <label for="sari_leblebi_kg">Sarı Leblebi KG/H </label>
        <input id="sari_leblebi_kg" type="text" name="sari_leblebi_kg"
            min="0" placeholder="Sarı Leblebi Kapasitesini Giriniz"
            value="{{ old('sari_leblebi_kg') }}" class="form-control">
        @error('sari_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="citir_leblebi_kg">
    <div class="form-group">
        <label for="citir_leblebi_kg">Çıtır Leblebi KG/H </label>
        <input id="citir_leblebi_kg" type="text" name="citir_leblebi_kg"
            min="0" placeholder="Çıtır Leblebi Kapasitesini Giriniz"
            value="{{ old('citir_leblebi_kg') }}" class="form-control">
        @error('citir_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="kaplamali_leblebi_kg">
    <div class="form-group">
        <label for="kaplamali_leblebi_kg">Kaplamalı Leblebi KG/H </label>
        <input id="kaplamali_leblebi_kg" type="text" name="kaplamali_leblebi_kg"
            min="0" placeholder="Kaplamalı Leblebi Kapasitesini Giriniz"
            value="{{ old('kaplamali_leblebi_kg') }}" class="form-control">
        @error('kaplamali_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="tofy_leblebi_kg">
    <div class="form-group">
        <label for="tofy_leblebi_kg">Tofy Leblebi KG/H </label>
        <input id="tofy_leblebi_kg" type="text" name="tofy_leblebi_kg"
            min="0" placeholder="Tofy Leblebi Kapasitesini Giriniz"
            value="{{ old('tofy_leblebi_kg') }}" class="form-control">
        @error('tofy_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="soslu_leblebi_kg">
    <div class="form-group">
        <label for="soslu_leblebi_kg">Soslu Leblebi KG/H </label>
        <input id="soslu_leblebi_kg" type="text" name="soslu_leblebi_kg"
            min="0" placeholder="Soslu Leblebi Kapasitesini Giriniz"
            value="{{ old('soslu_leblebi_kg') }}" class="form-control">
        @error('soslu_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="ham_leblebi_kg">
    <div class="form-group">
        <label for="ham_leblebi_kg">Ham Leblebi KG/H </label>
        <input id="ham_leblebi_kg" type="text" name="ham_leblebi_kg"
            min="0" placeholder="Ham Leblebi Kapasitesini Giriniz"
            value="{{ old('ham_leblebi_kg') }}" class="form-control">
        @error('ham_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="leblebi_sekeri_kg">
    <div class="form-group">
        <label for="leblebi_sekeri_kg">Leblebi Şekeri KG/H </label>
        <input id="leblebi_sekeri_kg" type="text" name="leblebi_sekeri_kg"
            min="0" placeholder="Leblebi Şekeri Kapasitesini Giriniz"
            value="{{ old('leblebi_sekeri_kg') }}" class="form-control">
        @error('leblebi_sekeri_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="tuzlu_leblebi_kg">
    <div class="form-group">
        <label for="tuzlu_leblebi_kg">Tuzlu Leblebi KG/H </label>
        <input id="tuzlu_leblebi_kg" type="text" name="tuzlu_leblebi_kg"
            min="0" placeholder="Tuzlu Leblebi Kapasitesini Giriniz"
            value="{{ old('tuzlu_leblebi_kg') }}" class="form-control">
        @error('tuzlu_leblebi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<!--Çekirdek-->
<div class="col-md-2 d-none" id="ay_cekirdegi_kg">
    <div class="form-group">
        <label for="ay_cekirdegi_kg">Ay Çekirdeği KG/H </label>
        <input id="ay_cekirdegi_kg" type="text" name="ay_cekirdegi_kg"
            min="0" placeholder="Ay Çekirdeği Kapasitesini Giriniz"
            value="{{ old('ay_cekirdegi_kg') }}" class="form-control">
        @error('ay_cekirdegi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="kabak_cekirdegi_kg">
    <div class="form-group">
        <label for="kabak_cekirdegi_kg">Kabak Çekirdeği KG/H </label>
        <input id="kabak_cekirdegi_kg" type="text" name="kabak_cekirdegi_kg"
            min="0" placeholder="Kabak Çekirdeği Kapasitesini Giriniz"
            value="{{ old('kabak_cekirdegi_kg') }}" class="form-control">
        @error('kabak_cekirdegi_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<!--Badem-->
<div class="col-md-2 d-none" id="badem_kg">
    <div class="form-group">
        <label for="badem_kg">Badem KG/H </label>
        <input id="badem_kg" type="text" name="badem_kg" min="0"
            placeholder="Badem Kapasitesini Giriniz" value="{{ old('badem_kg') }}"
            class="form-control">
        @error('badem_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="kabuklu_badem_kg">
    <div class="form-group">
        <label for="kabuklu_badem_kg">Kabuklu Badem KG/H </label>
        <input id="kabuklu_badem_kg" type="text" name="kabuklu_badem_kg"
            min="0" placeholder="Kabuklu Badem Kapasitesini Giriniz"
            value="{{ old('kabuklu_badem_kg') }}" class="form-control">
        @error('kabuklu_badem_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="badem_sekeri_kg">
    <div class="form-group">
        <label for="badem_sekeri_kg">Badem Şekeri KG/H </label>
        <input id="badem_sekeri_kg" type="text" name="badem_sekeri_kg"
            min="0" placeholder="Badem Şekeri Kapasitesini Giriniz"
            value="{{ old('badem_sekeri_kg') }}" class="form-control">
        @error('badem_sekeri_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<!--Diğerleri-->
<div class="col-md-2 d-none" id="kahve_kg">
    <div class="form-group">
        <label for="kahve_kg">Kahve KG/H </label>
        <input id="kahve_kg" type="text" name="kahve_kg" min="0"
            placeholder="Kahve Kapasitesini Giriniz" value="{{ old('kahve_kg') }}"
            class="form-control">
        @error('kahve_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="cips_kg">
    <div class="form-group">
        <label for="cips_kg">Cips KG/H </label>
        <input id="cips_kg" type="text" name="cips_kg" min="0"
            placeholder="Cips Kapasitesini Giriniz" value="{{ old('cips_kg') }}"
            class="form-control">
        @error('cips_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="misir_kg">
    <div class="form-group">
        <label for="misir_kg">Mısır KG/H </label>
        <input id="misir_kg" type="text" name="misir_kg" min="0"
            placeholder="Mısır Kapasitesini Giriniz" value="{{ old('misir_kg') }}"
            class="form-control">
        @error('misir_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="kaju_kg">
    <div class="form-group">
        <label for="kaju_kg">Kaju KG/H </label>
        <input id="kaju_kg" type="text" name="kaju_kg" min="0"
            placeholder="Kaju Kapasitesini Giriniz" value="{{ old('kaju_kg') }}"
            class="form-control">
        @error('kaju_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="findik_kg">
    <div class="form-group">
        <label for="findik_kg">Fındık KG/H </label>
        <input id="findik_kg" type="text" name="findik_kg" min="0"
            placeholder="Fındık Kapasitesini Giriniz" value="{{ old('findik_kg') }}"
            class="form-control">
        @error('findik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="col-md-2 d-none" id="kabuklu_findik_kg">
    <div class="form-group">
        <label for="kabuklu_findik_kg">Kabuklu Fındık KG/H </label>
        <input id="kabuklu_findik_kg" type="text" name="kabuklu_findik_kg"
            min="0" placeholder="Kabuklu Fındık Kapasitesini Giriniz"
            value="{{ old('kabuklu_findik_kg') }}" class="form-control">
        @error('kabuklu_findik_kg')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
</div>
<!------------------------------------------------------------------------------------------>
