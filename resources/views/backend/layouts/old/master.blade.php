<!DOCTYPE html>
<html lang="en">

@include('backend.layouts.head')

<body id="">
  <div id="wrapper">
    @include('backend.layouts.sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        @include('backend.layouts.header')
        @yield('main-content')
      </div>
      <!-- End of Main Content -->
      @include('backend.layouts.footer')
</body>

</html>
