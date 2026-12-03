@php
  $productGroups = [
    'FISTIK KATEGORİSİ' => [
      'fistik'           => 'Fıstık',
      'tuzlu_fistik'     => 'Tuzlu Fıstık',
      'kabuklu_fistik'   => 'Kabuklu Fıstık',
      'antep_fistigi'    => 'Antep Fıstığı',
      'soslu_fistik'     => 'Soslu Fıstık',
      'kaplamali_fistik' => 'Kaplamalı Fıstık',
      'tofy_fistik'      => 'Tofy Fıstık',
      'amigo_fistik'     => 'Amigo Fıstık',
    ],
    'LEBLEBİ KATEGORİSİ' => [
      'leblebi'           => 'Leblebi',
      'beyaz_leblebi'     => 'Beyaz Leblebi',
      'sari_leblebi'      => 'Sarı Leblebi',
      'citir_leblebi'     => 'Çıtır Leblebi',
      'kaplamali_leblebi' => 'Kaplamalı Leblebi',
      'tofy_leblebi'      => 'Tofy Leblebi',
      'soslu_leblebi'     => 'Soslu Leblebi',
      'ham_leblebi'       => 'Ham Leblebi',
      'tuzlu_leblebi'     => 'Tuzlu Leblebi',
      'leblebi_sekeri'    => 'Leblebi Şekeri',
    ],
    'ÇEKİRDEK KATEGORİSİ' => [
      'ay_cekirdegi'    => 'Ay Çekirdeği',
      'kabak_cekirdegi' => 'Kabak Çekirdeği',
    ],
    'BADEM KATEGORİSİ' => [
      'badem'         => 'Badem',
      'kabuklu_badem' => 'Kabuklu Badem',
      'badem_sekeri'  => 'Badem Şekeri',
    ],
    'FINDIK KATEGORİSİ' => [
      'findik'         => 'Fındık',
      'kabuklu_findik' => 'Kabuklu Fındık',
    ],
    'DİĞER ÜRÜNLER KATEGORİSİ' => [
      'kaju'  => 'Kaju',
      'misir' => 'Mısır',
      'cips'  => 'Cips',
      'kahve' => 'Kahve',
    ],
  ];

  $selectedTypes = old('product_type', isset($product) && $product->product_type
      ? explode(',', $product->product_type)
      : []);
@endphp

<div class="col-md-12">
  <div class="pf-sub-card mb-3">
    <div class="pf-sub-header">
      <i class="fas fa-tachometer-alt mr-1 text-primary"></i>
      <span>Ürün Tipleri & Saatlik Kapasiteler (KG/H)</span>
    </div>
    <div class="pf-sub-body">
      <div class="form-group mb-2">
        <label for="product_type" class="pf-label">İşlenebilen Ürünleri Seçiniz</label>
        <select name="product_type[]" class="form-control selectpicker" id="product_type"
                multiple data-live-search="true" data-selected-text-format="count > 4"
                title="--İşlenebilen Ürünleri Seçiniz--">
          @foreach($productGroups as $groupLabel => $items)
            <optgroup label="{{ $groupLabel }}">
              @foreach($items as $key => $label)
                <option value="{{ $key }}" {{ in_array($key, $selectedTypes) ? 'selected' : '' }}>
                  {{ $label }}
                </option>
              @endforeach
            </optgroup>
          @endforeach
        </select>
      </div>

      <div class="row mt-3">
        @foreach($productGroups as $items)
          @foreach($items as $key => $label)
            @php
              $fieldName = $key . '_kg';
              $fieldVal  = old($fieldName, isset($product) ? ($product->{$fieldName} ?? '') : '');
              $isVisible = in_array($key, $selectedTypes) || filled($fieldVal);
            @endphp
            <div class="col-md-3 col-sm-6 {{ $isVisible ? '' : 'd-none' }}" id="{{ $fieldName }}">
              <div class="form-group mb-2">
                <label for="input_{{ $fieldName }}" class="pf-mini-label">{{ $label }} (KG/H)</label>
                <div class="input-group input-group-sm">
                  <input id="input_{{ $fieldName }}"
                         type="text"
                         name="{{ $fieldName }}"
                         placeholder="0"
                         value="{{ $fieldVal }}"
                         class="form-control pf-input">
                  <div class="input-group-append">
                    <span class="input-group-text pf-unit">kg/h</span>
                  </div>
                </div>
                @error($fieldName)
                  <span class="text-danger small">{{ $message }}</span>
                @enderror
              </div>
            </div>
          @endforeach
        @endforeach
      </div>
    </div>
  </div>
</div>
