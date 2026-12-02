<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('admin')}}">
        <div class="sidebar-brand-text mx-1">
            <img src="https://res.cloudinary.com/daaju13at/image/upload/v1659017583/Efor%20Makina/bg-logo4_z3nol7.png" alt="logo">
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
      <a class="nav-link" href="{{route('admin')}}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Yönetim Paneli</span></a>
    </li>

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('file-manager')}}">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Medya Yöneticisi</span>
        </a>
    </li>
    
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
        <i class="fas fa-image"></i>
        <span>Slider Yönetimi</span>
      </a>
      <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
          <h6 class="collapse-header">Slider Seçenekleri:</h6>
          <a class="collapse-item" href="{{route('banner.index')}}">Aktif Sliderlar</a>
          <a class="collapse-item" href="{{route('banner.create')}}">Slider Ekle</a>
        </div>
      </div>
    </li>


     <!-- Seo -->
     <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#seoCollapse" aria-expanded="true" aria-controls="seoCollapse">
        <i class="fas fa-search"></i>
        <span>SEO Ayarları</span>
      </a>
      <div id="seoCollapse" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
          <h6 class="collapse-header">Seo Seçenekleri:</h6>
          <a class="collapse-item" href="{{route('seo.index')}}">Seo Ayarları</a>
          <a class="collapse-item" href="{{route('seo.create')}}">Seo Ayarı Ekle</a>
        </div>
      </div>
  </li>


    <hr class="sidebar-divider">

    <!-- Kategoriler -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#categoryCollapse" aria-expanded="true" aria-controls="categoryCollapse">
          <i class="fas fa-sitemap"></i>
          <span>Kategoriler</span>
        </a>
        <div id="categoryCollapse" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Kategori Seçenekleri:</h6>
            <a class="collapse-item" href="{{route('category.index')}}">Tüm Kategoriler</a>
            <a class="collapse-item" href="{{route('category.create')}}">Kategori Ekle</a>
          </div>
        </div>
    </li>

    {{-- Ürünler --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#productCollapse" aria-expanded="true" aria-controls="productCollapse">
          <i class="fas fa-cubes"></i>
          <span>Ürünler</span>
        </a>
        <div id="productCollapse" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Seçenekler:</h6>
            <a class="collapse-item" href="{{route('product.index')}}">Tüm Ürünler</a>
            <a class="collapse-item" href="{{route('product.create')}}">Ürün Ekle</a>
          </div>
        </div>
    </li>

    <!-- Teklifler -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('teklif-yonetim.index')}}">
        <i class="fas fa-file"></i>
          <span>Teklifler</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- İş Başvuruları -->
    <li class="nav-item">
      <a class="nav-link" href="{{route('insan-kaynaklari')}}">
        <i class="fas fa-hand-paper"></i>
        <span>İş Başvuruları</span>
      </a>
    </li>

     <!-- Bayilik Başvuruları -->
     <li class="nav-item">
      <a class="nav-link" href="{{route('bayilik-yonetim')}}">
        <i class="fas fa-link"></i>
        <span>Bayilik Başvuruları</span>
      </a>
    </li>

      <!-- İletişim -->
    <li class="nav-item">
      <a class="nav-link" href="{{route('message.index')}}">
        <i class="fas fa-phone"></i>
        <span>İletişim</span>
      </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Blog
    </div>

    <!-- Blog -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#postCollapse" aria-expanded="true" aria-controls="postCollapse">
        <i class="fas fa-fw fa-folder"></i>
        <span>Blog</span>
      </a>
      <div id="postCollapse" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
          <h6 class="collapse-header">Gönderi Seçenekleri:</h6>
          <a class="collapse-item" href="{{route('post.index')}}">Tüm Gönderiler</a>
          <a class="collapse-item" href="{{route('post.create')}}">Gönderi Oluştur</a>
        </div>
      </div>
    </li>

     <!-- Blog Kategori -->
     <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#postCategoryCollapse" aria-expanded="true" aria-controls="postCategoryCollapse">
          <i class="fas fa-sitemap fa-folder"></i>
          <span>Blog Kategori</span>
        </a>
        <div id="postCategoryCollapse" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Blog Kategori Seçenekleri:</h6>
            <a class="collapse-item" href="{{route('post-category.index')}}">Tüm Blog Kategorileri</a>
            <a class="collapse-item" href="{{route('post-category.create')}}">Blog Kategori Ekle</a>
          </div>
        </div>
     </li>

      <!-- Etiketler -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#tagCollapse" aria-expanded="true" aria-controls="tagCollapse">
            <i class="fas fa-tags fa-folder"></i>
            <span>Etiketler</span>
        </a>
        <div id="tagCollapse" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Etiket Seçenekleri:</h6>
            <a class="collapse-item" href="{{route('post-tag.index')}}">Tüm Etiketler</a>
            <a class="collapse-item" href="{{route('post-tag.create')}}">Etiket Ekle</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
     <!-- Heading -->
    <div class="sidebar-heading">
        Genel Ayarlar
    </div>
     <!-- Users -->
     <li class="nav-item">
        <a class="nav-link" href="{{route('users.index')}}">
          <i class="fas fa-users"></i>
          <span>Kullanıcılar</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('mailsettings')}}">
            <i class="fas fa-envelope"></i>
            <span>Mail Ayarları</span></a>
    </li>
     <!-- General settings -->
     <li class="nav-item">
        <a class="nav-link" href="{{route('settings')}}">
            <i class="fas fa-cog"></i>
            <span>Ayarlar</span></a>
    </li>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
