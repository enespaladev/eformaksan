        <!-- Meta Alan -->
        <meta charset="UTF-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="facebook-domain-verification" content="k15s4nl1fc95lqvwwzkzpysf1n8utp" />
        @yield('meta')
        
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="{{asset('frontend/images/icons/favicon.png')}}"/>
        <!--===============================================================================================-->
        <link rel="stylesheet" type="text/css" href="{{asset('frontend/vendor/slick/slick.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('frontend/vendor/select2/select2.min.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('frontend/vendor/bootstrap/css/bootstrap.min.css')}}">
        <noscript id="deferred-styles">
            <link rel="stylesheet" type="text/css" href="{{asset('frontend/vendor/lightbox2/css/lightbox.min.css')}}">
            <link rel="stylesheet" type="text/css" href="{{asset('frontend/vendor/owlcarousel/assets/owl.carousel.min.css')}}">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/6.6.4/css/flag-icons.min.css" integrity="sha512-uvXdJud8WaOlQFjlz9B15Yy2Au/bMAvz79F7Xa6OakCl2jvQPdHD0hb3dEqZRdSwG4/sknePXlE7GiarwA/9Wg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
            
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        </noscript>
        <link rel="stylesheet" type="text/css" href="{{asset('frontend/css/theme.css?v.0.7.2')}}">
        <!--===============================================================================================-->
        @yield('css')
        <!--===============================================================================================-->
        @yield('scripts')
        
        <style>
            body,
            html {
                font-display: swap !important;
                height: 100%;
                font-family: Poppins-Medium, sans-serif;
                font-weight: 400;
            }
        </style>