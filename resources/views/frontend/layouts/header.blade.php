<header class="header-fixed">
    <div class="wrap-menu-header gradient1 trans-0-4">
        <div class="header_container h-full">
            <div class="wrap_header trans-0-3">
                 <!-- Logo -->
                <div class="logo">
                    @php
                        $settings=DB::table('settings')->get();
                    @endphp 
                    <a href="{{route('home')}}"><img src="@foreach($settings as $data) {{$data->logo}} @endforeach" alt="logo" width="146" height="90" ></a>
                </div>
					
                <!-- Menu -->
                <div class="wrap_menu p-l-0-xl">
                    <nav class="menu">
                        <ul class="main_menu">
                        @if(App::getLocale()=="tr")
                            <li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
							<li><a href="{{route('kurumsal')}}">@lang('anasayfa.kurumsal')</a></li>
                            <li><a href="{{route('urunler')}}">@lang('anasayfa.urunler')</a></li>
                            <li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
                            <li><a href="{{route('blog')}}">@lang('anasayfa.blog')</a></li>
                            <li><a href="https://e-katalog.eformaksan.com">E-Katalog</a></li>
                            <li><a href="{{route('iletisim')}}">@lang('anasayfa.iletisim')</a></li>
                        @elseif(App::getLocale()=="en")
                            <li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
                            <li><a href="{{route('corporate')}}">@lang('anasayfa.kurumsal')</a></li>
                            <li><a href="{{route('product-lists')}}">@lang('anasayfa.urunler')</a></li>
                            <li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
                            <li><a href="{{route('blog')}}">@lang('anasayfa.blog')</a></li>
                            <li><a href="https://e-katalog.eformaksan.com">E-Catalog</a></li>
                            <li><a href="{{route('contact')}}">@lang('anasayfa.iletisim')</a></li>
                        @elseif(App::getLocale()=="ru")
                            <li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
                            <li><a href="{{route('corporate-ru')}}">@lang('anasayfa.kurumsal')</a></li>
                            <li><a href="{{route('product-lists-ru')}}">@lang('anasayfa.urunler')</a></li>
                            <li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
                            <li><a href="{{route('blog-ru')}}">@lang('anasayfa.blog')</a></li>
                            <li><a href="https://e-katalog.eformaksan.com">электронный каталог</a></li>
                            <li><a href="{{route('contact-ru')}}">@lang('anasayfa.iletisim')</a></li>
                        @elseif(App::getLocale()=="ar") 
                            <li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
                            <li><a href="{{route('corporate-ar')}}">@lang('anasayfa.kurumsal')</a></li>
                            <li><a href="{{route('product-lists-ar')}}">@lang('anasayfa.urunler')</a></li>
                            <li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
                            <li><a href="{{route('blog-ar')}}">@lang('anasayfa.blog')</a></li>
                            <li><a href="https://e-katalog.eformaksan.com">الكتالوج الإ</a></li>
                            <li><a href="{{route('contact-ar')}}">@lang('anasayfa.iletisim')</a></li>
                        @endif
                        </ul>
					</nav>
				</div>
				
				<div class="header-iletisim">
                    @if(App::getLocale()=="tr")
                        <i class="fa-solid fa-cubes"></i>
                        <a href="{{route('urunler')}}">@lang('anasayfa.urunler')</a>
                    @elseif(App::getLocale()=="en")
                        <i class="fa-solid fa-cubes"></i>
                        <a href="{{route('product-lists')}}">@lang('anasayfa.urunler')</a>
                    @elseif(App::getLocale()=="ru")
                        <i class="fa-solid fa-cubes"></i>
                        <a href="{{route('product-lists-ru')}}">@lang('anasayfa.urunler')</a>
                    @elseif(App::getLocale()=="ar")
                        <i class="fa-solid fa-cubes"></i>
                        <a href="{{route('product-lists-ar')}}">@lang('anasayfa.urunler')</a>
                    @endif
                </div>
				
				@include('frontend.partials.language-switcher')
                
                <div class="social flex-w flex-l-m p-r-20">
                    <button type="button" name="btn-show-sidebar" role="button" aria-label="show-sidebar" class="btn-show-sidebar m-l-33 trans-0-4"></button>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Sidebar Başlangıç -->
<aside class="sidebar trans-0-4">
    <button type="button" name="btn-hide-sidebar" role="button" aria-label="hide-sidebar" class="btn-hide-sidebar fa-solid fa-square-xmark color0-hov trans-0-4"></button>
    <ul class="menu-sidebar p-t-70 p-b-40">
        @if(App::getLocale()=="tr")
            <li class="side-item t-center m-b-13"><a href="{{route('home')}}" class="c-black txt19">@lang('anasayfa.anasayfa')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('kurumsal')}}" class="c-black txt19">@lang('anasayfa.kurumsal')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('urunler')}}" class="c-black txt19">@lang('anasayfa.urunler')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('bayilik')}}" class="c-black txt19">@lang('anasayfa.bayilik')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('blog')}}" class="c-black txt19">@lang('anasayfa.blog')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('insan-kaynaklari')}}" class="c-black txt19">@lang('anasayfa.insankaynaklari')</a></li>
            <li class="side-item t-center m-b-33"><a href="{{route('iletisim')}}" class="c-black txt19">@lang('anasayfa.iletisim')</a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">E-Katalog</a></li>
        @elseif(App::getLocale()=="en")    
            <li class="side-item t-center m-b-13"><a href="{{route('home')}}" class="c-black txt19">@lang('anasayfa.anasayfa')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('corporate')}}" class="c-black txt19">@lang('anasayfa.kurumsal')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('product-lists')}}" class="c-black txt19">@lang('anasayfa.urunler')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('bayilik')}}" class="c-black txt19">@lang('anasayfa.bayilik')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('blog')}}" class="c-black txt19">@lang('anasayfa.blog')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('human-resource')}}" class="c-black txt19">@lang('anasayfa.insankaynaklari')</a></li>
            <li class="side-item t-center m-b-33"><a href="{{route('contact')}}" class="c-black txt19">@lang('anasayfa.iletisim')</a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">E-Catalog</a></li>
        @elseif(App::getLocale()=="ru")    
            <li class="side-item t-center m-b-13"><a href="{{route('home')}}" class="c-black txt19">@lang('anasayfa.anasayfa')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('corporate-ru')}}" class="c-black txt19">@lang('anasayfa.kurumsal')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('product-lists-ru')}}" class="c-black txt19">@lang('anasayfa.urunler')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('bayilik')}}" class="c-black txt19">@lang('anasayfa.bayilik')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('blog-ru')}}" class="c-black txt19">@lang('anasayfa.blog')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('human-resource-ru')}}" class="c-black txt19">@lang('anasayfa.insankaynaklari')</a></li>
            <li class="side-item t-center m-b-33"><a href="{{route('contact-ru')}}" class="c-black txt19">@lang('anasayfa.iletisim')</a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">электронный каталог</a></li>
        @elseif(App::getLocale()=="ar")    
            <li class="side-item t-center m-b-13"><a href="{{route('home')}}" class="c-black txt19">@lang('anasayfa.anasayfa')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('corporate-ar')}}" class="c-black txt19">@lang('anasayfa.kurumsal')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('product-lists-ar')}}" class="c-black txt19">@lang('anasayfa.urunler')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('bayilik')}}" class="c-black txt19">@lang('anasayfa.bayilik')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('blog-ar')}}" class="c-black txt19">@lang('anasayfa.blog')</a></li>
            <li class="side-item t-center m-b-13"><a href="{{route('human-resource-ar')}}" class="c-black txt19">@lang('anasayfa.insankaynaklari')</a></li>
            <li class="side-item t-center m-b-33"><a href="{{route('contact-ar')}}" class="c-black txt19">@lang('anasayfa.iletisim')</a></li>
            <li class="side-item t-center m-b-33"><a href="https://e-katalog.eformaksan.com" class="c-black txt19">الكتالوج الإلكتروني</a></li>
        @endif
	</ul>	
</aside>

