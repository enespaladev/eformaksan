<!DOCTYPE html>
<html lang="tr">

@include('backend.layouts.head')

<body id="page-top" class="modern-admin">
  <div id="wrapper">
    @include('backend.layouts.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        @include('backend.layouts.header')
        @yield('main-content')
      </div>
      <!-- End of Main Content -->
      {{-- footer: içerik sarmalayıcısını ve #wrapper'ı kapatır, script'leri yükler --}}
      @include('backend.layouts.footer')
</body>

</html>
