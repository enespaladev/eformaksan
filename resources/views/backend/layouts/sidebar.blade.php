@php
  /*
   * Menü tek yerden yönetilir. Yeni bir menü eklemek için diziye bir satır eklemen yeterli.
   *  type: link | group | heading | divider
   *  active: routeIs() desenleri; eşleşirse öğe aktif olur, gruplar otomatik açılır.
   */
  $menu = [
    ['type' => 'link', 'label' => 'Yönetim Paneli', 'icon' => 'fa-tachometer-alt', 'route' => 'admin', 'active' => ['admin']],
    ['type' => 'link', 'label' => 'Medya Yöneticisi', 'icon' => 'fa-folder-open', 'route' => 'file-manager', 'active' => ['file-manager*']],

    ['type' => 'group', 'label' => 'Slider Yönetimi', 'icon' => 'fa-image', 'header' => 'Slider Seçenekleri:', 'active' => ['banner.*'], 'items' => [
      ['Aktif Sliderlar', 'banner.index'],
      ['Slider Ekle', 'banner.create'],
    ]],
    ['type' => 'group', 'label' => 'SEO Ayarları', 'icon' => 'fa-search', 'header' => 'Seo Seçenekleri:', 'active' => ['seo.*'], 'items' => [
      ['Seo Ayarları', 'seo.index'],
      ['Seo Ayarı Ekle', 'seo.create'],
    ]],

    ['type' => 'divider'],

    ['type' => 'group', 'label' => 'Kategoriler', 'icon' => 'fa-sitemap', 'header' => 'Kategori Seçenekleri:', 'active' => ['category.*'], 'items' => [
      ['Tüm Kategoriler', 'category.index'],
      ['Kategori Ekle', 'category.create'],
    ]],
    ['type' => 'group', 'label' => 'Ürünler', 'icon' => 'fa-cubes', 'header' => 'Seçenekler:', 'active' => ['product.*'], 'items' => [
      ['Tüm Ürünler', 'product.index'],
      ['Ürün Ekle', 'product.create'],
    ]],
    ['type' => 'link', 'label' => 'Teklifler', 'icon' => 'fa-file', 'route' => 'teklif-yonetim.index', 'active' => ['teklif-yonetim.*']],

    ['type' => 'divider'],

    ['type' => 'link', 'label' => 'İş Başvuruları', 'icon' => 'fa-hand-paper', 'route' => 'insan-kaynaklari', 'active' => ['insan-kaynaklari*']],
    ['type' => 'link', 'label' => 'Bayilik Başvuruları', 'icon' => 'fa-link', 'route' => 'bayilik-yonetim', 'active' => ['bayilik-yonetim*']],
    ['type' => 'link', 'label' => 'İletişim', 'icon' => 'fa-phone', 'route' => 'message.index', 'active' => ['message.*']],

    ['type' => 'divider'],
    ['type' => 'heading', 'label' => 'Blog'],

    ['type' => 'group', 'label' => 'Blog', 'icon' => 'fa-folder', 'header' => 'Gönderi Seçenekleri:', 'active' => ['post.*'], 'items' => [
      ['Tüm Gönderiler', 'post.index'],
      ['Gönderi Oluştur', 'post.create'],
    ]],
    ['type' => 'group', 'label' => 'Blog Kategori', 'icon' => 'fa-sitemap', 'header' => 'Blog Kategori Seçenekleri:', 'active' => ['post-category.*'], 'items' => [
      ['Tüm Blog Kategorileri', 'post-category.index'],
      ['Blog Kategori Ekle', 'post-category.create'],
    ]],
    ['type' => 'group', 'label' => 'Etiketler', 'icon' => 'fa-tags', 'header' => 'Etiket Seçenekleri:', 'active' => ['post-tag.*'], 'items' => [
      ['Tüm Etiketler', 'post-tag.index'],
      ['Etiket Ekle', 'post-tag.create'],
    ]],

    ['type' => 'divider', 'class' => 'd-none d-md-block'],
    ['type' => 'heading', 'label' => 'Genel Ayarlar'],

    ['type' => 'link', 'label' => 'Kullanıcılar', 'icon' => 'fa-users', 'route' => 'users.index', 'active' => ['users.*']],
    ['type' => 'link', 'label' => 'Mail Ayarları', 'icon' => 'fa-envelope', 'route' => 'mailsettings', 'active' => ['mailsettings*']],
    ['type' => 'link', 'label' => 'Ayarlar', 'icon' => 'fa-cog', 'route' => 'settings', 'active' => ['settings*']],
  ];
@endphp

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin') }}" style="padding-top: 1.5rem; padding-bottom: 1.5rem">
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
                    <i class="fas fa-fw {{ $m['icon'] }}"></i>
                    <span>{{ $m['label'] }}</span>
                </a>
            </li>

        @elseif ($m['type'] === 'group')
            @php $cid = 'menuCollapse' . $i; @endphp
            <li class="nav-item {{ $isActive ? 'active' : '' }}">
                <a class="nav-link {{ $isActive ? '' : 'collapsed' }}" href="#" data-toggle="collapse"
                   data-target="#{{ $cid }}" aria-expanded="{{ $isActive ? 'true' : 'false' }}" aria-controls="{{ $cid }}">
                    <i class="fas fa-fw {{ $m['icon'] }}"></i>
                    <span>{{ $m['label'] }}</span>
                </a>
                <div id="{{ $cid }}" class="collapse {{ $isActive ? 'show' : '' }}" data-parent="#accordionSidebar">
                    <div class=" collapse-inner rounded">
                        <h6 class="collapse-header">{{ $m['header'] }}</h6>
                        @foreach ($m['items'] as [$itemLabel, $itemRoute])
                            <a class="collapse-item {{ request()->routeIs($itemRoute) ? 'active' : '' }}" href="{{ route($itemRoute) }}">{{ $itemLabel }}</a>
                        @endforeach
                    </div>
                </div>
            </li>
        @endif
    @endforeach

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline mt-2 mb-3">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
