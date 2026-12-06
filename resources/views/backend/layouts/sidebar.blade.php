@php
  /*
  - Menü tek yerden yönetilir. Yeni bir menü eklemek için diziye bir satır eklemen yeterli.
  - type: link | group | heading | divider
  - active: routeIs() desenleri; eşleşirse öğe aktif olur, gruplar otomatik açılır.
  */
  $menu = [
    ['type' => 'link', 'label' => 'Yönetim Paneli', 'icon' => 'fa-tachometer-alt', 'route' => 'admin', 'active' => ['admin']],

    ['type' => 'heading', 'label' => 'İçerik & Vitrin'],

    ['type' => 'group', 'label' => 'Slider Yönetimi', 'icon' => 'fa-images', 'header' => 'Slider Seçenekleri', 'active' => ['banner.*'], 'items' => [
      ['Aktif Sliderlar', 'banner.index'],
      ['Slider Ekle', 'banner.create'],
    ]],
    ['type' => 'group', 'label' => 'SEO Ayarları', 'icon' => 'fa-search', 'header' => 'SEO Seçenekleri', 'active' => ['seo.*'], 'items' => [
      ['SEO Ayarları', 'seo.index'],
      ['SEO Ayarı Ekle', 'seo.create'],
    ]],

    ['type' => 'divider'],
    ['type' => 'heading', 'label' => 'Katalog & Satış'],

    ['type' => 'group', 'label' => 'Kategoriler', 'icon' => 'fa-sitemap', 'header' => 'Kategori Seçenekleri', 'active' => ['category.*'], 'items' => [
      ['Tüm Kategoriler', 'category.index'],
      ['Kategori Ekle', 'category.create'],
    ]],
    ['type' => 'group', 'label' => 'Ürünler', 'icon' => 'fa-cubes', 'header' => 'Ürün Seçenekleri', 'active' => ['product.*'], 'items' => [
      ['Tüm Ürünler', 'product.index'],
      ['Ürün Ekle', 'product.create'],
    ]],
    ['type' => 'link', 'label' => 'Teklifler', 'icon' => 'fa-file-invoice', 'route' => 'teklif-yonetim.index', 'active' => ['teklif-yonetim.*']],

    ['type' => 'divider'],
    ['type' => 'heading', 'label' => 'Talepler & İletişim'],

    ['type' => 'link', 'label' => 'İş Başvuruları', 'icon' => 'fa-user-tie', 'route' => 'admin.insan-kaynaklari', 'active' => ['admin.insan-kaynaklari*', 'insan-kaynaklari*']],
    ['type' => 'link', 'label' => 'Bayilik Başvuruları', 'icon' => 'fa-handshake', 'route' => 'bayilik-yonetim', 'active' => ['bayilik-yonetim*']],
    ['type' => 'link', 'label' => 'İletişim Mesajları', 'icon' => 'fa-envelope-open-text', 'route' => 'message.index', 'active' => ['message.*']],

    ['type' => 'divider'],
    ['type' => 'heading', 'label' => 'Blog Yönetimi'],

    ['type' => 'group', 'label' => 'Blog Yazıları', 'icon' => 'fa-newspaper', 'header' => 'Gönderi Seçenekleri', 'active' => ['post.*'], 'items' => [
      ['Tüm Gönderiler', 'post.index'],
      ['Gönderi Oluştur', 'post.create'],
    ]],
    ['type' => 'group', 'label' => 'Blog Kategorileri', 'icon' => 'fa-folder-open', 'header' => 'Kategori Seçenekleri', 'active' => ['post-category.*'], 'items' => [
      ['Tüm Blog Kategorileri', 'post-category.index'],
      ['Blog Kategori Ekle', 'post-category.create'],
    ]],
    ['type' => 'group', 'label' => 'Etiketler', 'icon' => 'fa-tags', 'header' => 'Etiket Seçenekleri', 'active' => ['post-tag.*'], 'items' => [
      ['Tüm Etiketler', 'post-tag.index'],
      ['Etiket Ekle', 'post-tag.create'],
    ]],

    ['type' => 'divider', 'class' => 'd-none d-md-block'],
    ['type' => 'heading', 'label' => 'Sistem & Ayarlar'],

    ['type' => 'link', 'label' => 'Kullanıcılar', 'icon' => 'fa-users', 'route' => 'users.index', 'active' => ['users.*']],
    ['type' => 'link', 'label' => 'Mail Ayarları', 'icon' => 'fa-paper-plane', 'route' => 'mailsettings', 'active' => ['mailsettings*']],
    ['type' => 'link', 'label' => 'Genel Ayarlar', 'icon' => 'fa-cog', 'route' => 'settings', 'active' => ['settings*']],
  ];
@endphp

<ul class="navbar-nav sidebar sidebar-dark accordion modern-sidebar" id="accordionSidebar">

  {{-- Marka / Logo Alanı --}}
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin') }}">
    <span class="sidebar-logo-badge">
      <img src="{{ asset('frontend/images/logo/logo-beyaz.png') }}" alt="Efor Makina">
    </span>
  </a>

  <hr class="sidebar-divider my-0">

  @foreach ($menu as $i => $m)
    @php $isActive = isset($m['active']) && request()->routeIs(...$m['active']); @endphp

    @if ($m['type'] === 'divider')
      <hr class="sidebar-divider {{ $m['class'] ?? '' }}">

    @elseif ($m['type'] === 'heading')
      <div class="sidebar-heading">{{ $m['label'] }}</div>

    @elseif ($m['type'] === 'link')
      <li class="nav-item {{ $isActive ? 'active' : '' }}">
        <a class="nav-link" href="{{ route($m['route']) }}">
          <span class="ms-icon-wrap">
            <i class="fas fa-fw {{ $m['icon'] }}"></i>
          </span>
          <span class="ms-label">{{ $m['label'] }}</span>
        </a>
      </li>

    @elseif ($m['type'] === 'group')
      @php $cid = 'menuCollapse' . $i; @endphp
      <li class="nav-item {{ $isActive ? 'active' : '' }}">
        <a class="nav-link {{ $isActive ? '' : 'collapsed' }}" href="#" data-toggle="collapse"
           data-target="#{{ $cid }}" aria-expanded="{{ $isActive ? 'true' : 'false' }}" aria-controls="{{ $cid }}">
          <span class="ms-icon-wrap">
            <i class="fas fa-fw {{ $m['icon'] }}"></i>
          </span>
          <span class="ms-label">{{ $m['label'] }}</span>
        </a>
        <div id="{{ $cid }}" class="collapse {{ $isActive ? 'show' : '' }}" data-parent="#accordionSidebar">
          <div class="collapse-inner">
            <h6 class="collapse-header">{{ $m['header'] }}</h6>
            @foreach ($m['items'] as [$itemLabel, $itemRoute])
              <a class="collapse-item {{ request()->routeIs($itemRoute) ? 'active' : '' }}" href="{{ route($itemRoute) }}">
                <span class="ms-sub-dot"></span>
                <span>{{ $itemLabel }}</span>
              </a>
            @endforeach
          </div>
        </div>
      </li>
    @endif
  @endforeach

  {{-- Sidebar Daraltma Butonu --}}
  <div class="text-center d-none d-md-inline mt-3 mb-4">
    <button class="rounded-circle border-0" id="sidebarToggle" title="Menüyü Daralt / Genişlet"></button>
  </div>

</ul>

@push('styles')
  <style>
    .modern-sidebar {
      background: linear-gradient(180deg, #162038 0%, #1c2947 55%, #141d33 100%) !important;
      box-shadow: 4px 0 20px rgba(15, 23, 42, .14);
      padding-bottom: 12px;
    }

    /* Logo Alanı */
    .modern-sidebar .sidebar-brand {
      height: auto;
      padding: 1.35rem 1rem;
      transition: opacity .15s;
    }
    .modern-sidebar .sidebar-brand:hover {
      opacity: .92;
    }
    .modern-sidebar .sidebar-logo-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 8px 14px;
      border-radius: 12px;
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .08);
    }
    .modern-sidebar .sidebar-logo-badge img {
      max-height: 36px;
      width: auto;
      object-fit: contain;
    }

    /* Ayırıcı & Grup Başlıkları */
    .modern-sidebar .sidebar-divider {
      border-top: 1px solid rgba(255, 255, 255, .07);
      margin: .65rem 1rem;
    }
    .modern-sidebar .sidebar-heading {
      color: rgba(255, 255, 255, .42);
      font-size: .66rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      padding: .35rem 1.25rem .25rem;
    }

    /* Ana Menü Öğeleri */
    .modern-sidebar .nav-item {
      padding: 2px 10px;
    }
    .modern-sidebar .nav-item .nav-link {
      display: flex;
      align-items: center;
      gap: 10px;
      width: 100%;
      padding: .62rem .85rem;
      border-radius: 10px;
      color: rgba(255, 255, 255, .74);
      font-size: .85rem;
      font-weight: 500;
      transition: background .15s ease, color .15s ease, transform .15s ease;
      position: relative;
    }
    .modern-sidebar .nav-item .nav-link:hover {
      background: rgba(255, 255, 255, .07);
      color: #fff;
    }
    .modern-sidebar .ms-icon-wrap {
      width: 28px;
      height: 28px;
      border-radius: 8px;
      background: rgba(255, 255, 255, .06);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: background .15s ease, color .15s ease;
    }
    .modern-sidebar .nav-item .nav-link i {
      font-size: .82rem;
      color: rgba(255, 255, 255, .68);
      margin-right: 0 !important;
      transition: color .15s ease;
    }
    .modern-sidebar .nav-item .nav-link:hover i {
      color: #fff;
    }

    /* Aktif Ana Menü Öğesi */
    .modern-sidebar .nav-item.active > .nav-link {
      background: rgba(78, 115, 223, .22);
      color: #fff;
      font-weight: 600;
      box-shadow: inset 3px 0 0 #4e73df;
    }
    .modern-sidebar .nav-item.active > .nav-link .ms-icon-wrap {
      background: #4e73df;
      color: #fff;
      box-shadow: 0 2px 8px rgba(78, 115, 223, .45);
    }
    .modern-sidebar .nav-item.active > .nav-link i {
      color: #fff;
    }

    /* Accordion Ok İkonu Hizalaması */
    .modern-sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
      margin-left: auto;
      font-size: .75rem;
      opacity: .65;
    }

    /* Açılır Alt Menü (Collapse Inner) */
    .modern-sidebar .collapse-inner {
      background: rgba(10, 16, 30, .45) !important;
      border: 1px solid rgba(255, 255, 255, .07);
      border-radius: 10px !important;
      padding: .45rem !important;
      margin: .3rem 0 .45rem !important;
      box-shadow: none !important;
    }
    .modern-sidebar .collapse-header {
      color: rgba(255, 255, 255, .4) !important;
      font-size: .65rem !important;
      font-weight: 700;
      letter-spacing: .06em;
      text-transform: uppercase;
      padding: .35rem .65rem !important;
      margin-bottom: 2px;
    }
    .modern-sidebar .collapse-item {
      display: flex !important;
      align-items: center;
      gap: 8px;
      padding: .48rem .75rem !important;
      margin: 2px 0 !important;
      border-radius: 8px !important;
      color: rgba(255, 255, 255, .72) !important;
      font-size: .82rem !important;
      font-weight: 500;
      transition: background .15s, color .15s, padding-left .15s;
    }
    .modern-sidebar .collapse-item:hover {
      background: rgba(255, 255, 255, .08) !important;
      color: #fff !important;
      padding-left: .95rem !important;
    }
    .modern-sidebar .ms-sub-dot {
      width: 5px;
      height: 5px;
      border-radius: 50%;
      background: rgba(255, 255, 255, .35);
      flex-shrink: 0;
      transition: background .15s, transform .15s;
    }
    .modern-sidebar .collapse-item:hover .ms-sub-dot {
      background: #7da0ff;
      transform: scale(1.25);
    }

    /* Aktif Alt Menü Öğesi */
    .modern-sidebar .collapse-item.active {
      background: rgba(78, 115, 223, .28) !important;
      color: #fff !important;
      font-weight: 600 !important;
    }
    .modern-sidebar .collapse-item.active .ms-sub-dot {
      background: #4e73df;
      box-shadow: 0 0 0 3px rgba(78, 115, 223, .35);
      transform: scale(1.2);
    }

    /* Sidebar Daraltma Butonu */
    .modern-sidebar #sidebarToggle {
      width: 2.25rem;
      height: 2.25rem;
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .1) !important;
      transition: background .15s, transform .15s;
    }
    .modern-sidebar #sidebarToggle:hover {
      background: rgba(78, 115, 223, .35);
      transform: scale(1.05);
    }

    /* Daraltılmış (Toggled) Mod Uyumluluğu */
    .modern-sidebar.toggled .nav-item {
      padding: 2px 6px;
    }
    .modern-sidebar.toggled .nav-item .nav-link {
      flex-direction: column;
      justify-content: center;
      gap: 4px;
      padding: .6rem .35rem;
      text-align: center;
    }
    .modern-sidebar.toggled .nav-item.active > .nav-link {
      box-shadow: none;
    }
    .modern-sidebar.toggled .ms-label {
      font-size: .68rem;
      line-height: 1.15;
    }
    .modern-sidebar.toggled .collapse-inner {
      background: #1b2744 !important;
      border: 1px solid rgba(255, 255, 255, .12);
      box-shadow: 0 10px 25px rgba(10, 15, 30, .35) !important;
    }
  </style>
@endpush