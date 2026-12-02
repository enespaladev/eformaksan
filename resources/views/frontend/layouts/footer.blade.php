<!-- Footer Başlangıç  -->
<div class="fables-light-background-color fables-main-text-color py-5">
	<div class="container">
		<div class="row">
			<div class="col-12 col-lg-4 mb-4 mb-lg-0">
				<a href="{{route('home')}}" class="fables-second-border-color border-bottom pb-3 d-block mb-3 mt-minus-13">
					<img src="{{asset('frontend/images/logo-dark.webp')}}" alt="Nuts roasting machine" width="200" height="55" >
                </a>
			    @php 
					$settings = DB::table('settings')->get();
				@endphp
				<p class="font-15 fables-main-text-color">
					@foreach ($settings as $data)
						@if (App::getLocale()=="tr")
							{{$data->footer_tr}}
						@elseif(App::getLocale()=="en")
							{{$data->footer_en}}
						@elseif(App::getLocale()=="ru")
							{{$data->footer_ru}}
						@elseif(App::getLocale()=="ar")
							{{$data->footer_ar}}
						@endif
					@endforeach
				</p> 
			</div>
             
            <div class="col-12 col-sm-6 col-lg-4">
				<h2 class="font-20 semi-font fables-second-border-color border-bottom pb-3">@lang('anasayfa.iletisim-merkezi')</h2>
				<div class="my-3">
					<h3 class="font-16 semi-font c-black">
						<i class="fa fa-map-marker fs-16 dis-inline-block size19" aria-hidden="true"></i>
						@lang('anasayfa.adres-bilgisi')
					</h3>
					<h4 class="font-14 fables-forth-text-color mt-2 ml-4 c-black">Eskihisar mah. 8016 sok No:8 Merkezefendi Denizli</h4>
				</div>
        
				<div class="my-3">
					<h3 class="font-16 semi-font c-black">
						<i class="fa fa-phone fs-16 dis-inline-block size19" aria-hidden="true"></i>
						@lang('anasayfa.telefon')
					</h3>
					<h4 class="font-13 fables-forth-text-color mt-2 ml-4 c-black">
						0(258) 241 10 60 </br>
						0(532) 567 10 60
					</h4>
				</div>
				<div class="my-3">
					<h3 class="font-16 semi-font c-black">
						<i class="fa fa-envelope fs-13 dis-inline-block size19" aria-hidden="true"></i>
						@lang('anasayfa.eposta')
					</h3>
					<h4 class="font-13 fables-forth-text-color mt-2 ml-4 c-black">info@eformaksan.com</h4>
				</div>
			</div>
                            
				<div class="col-12 col-sm-6 col-lg-4">
					<h2 class="font-20 semi-font fables-second-border-color border-bottom pb-3 mb-3">@lang('anasayfa.hizlimenu')</h2>
					<ul class="nav fables-footer-links">
						@if(App::getLocale()=="tr")
							<li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
							<li><a href="{{route('kurumsal')}}">@lang('anasayfa.kurumsal')</a></li>
							<li><a href="{{route('urunler')}}">@lang('anasayfa.urunler')</a></li>
							<li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
							<li><a href="{{route('blog')}}">@lang('anasayfa.blog')</a></li>
							<li><a href="{{route('insan-kaynaklari')}}">@lang('anasayfa.insankaynaklari')</a></li>
							<li><a href="{{route('iletisim')}}">@lang('anasayfa.iletisim')</a></li>
							<li><a href="https://e-katalog.eformaksan.com">E-Katalog</a></li>
						@elseif(App::getLocale()=="en")
							<li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
							<li><a href="{{route('corporate')}}">@lang('anasayfa.kurumsal')</a></li>
							<li><a href="{{route('product-lists')}}">@lang('anasayfa.urunler')</a></li>
							<li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
							<li><a href="{{route('blog')}}">@lang('anasayfa.blog')</a></li>
							<li><a href="{{route('human-resource')}}">@lang('anasayfa.insankaynaklari')</a></li>
							<li><a href="{{route('contact')}}">@lang('anasayfa.iletisim')</a></li>
							<li><a href="https://e-katalog.eformaksan.com">E-Catalog</a></li>
						@elseif(App::getLocale()=="ru")
							<li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
							<li><a href="{{route('corporate-ru')}}">@lang('anasayfa.kurumsal')</a></li>
							<li><a href="{{route('product-lists-ru')}}">@lang('anasayfa.urunler')</a></li>
							<li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
							<li><a href="{{route('blog-ru')}}">@lang('anasayfa.blog')</a></li>
							<li><a href="{{route('human-resource-ru')}}">@lang('anasayfa.insankaynaklari')</a></li>
							<li><a href="{{route('contact-ru')}}">@lang('anasayfa.iletisim')</a></li>
							<li><a href="https://e-katalog.eformaksan.com">электронный каталог</a></li>
						@elseif(App::getLocale()=="ar")
							<li><a href="{{route('home')}}">@lang('anasayfa.anasayfa')</a></li>
							<li><a href="{{route('corporate-ar')}}">@lang('anasayfa.kurumsal')</a></li>
							<li><a href="{{route('product-lists-ar')}}">@lang('anasayfa.urunler')</a></li>
							<li><a href="{{route('bayilik')}}">@lang('anasayfa.bayilik')</a></li>
							<li><a href="{{route('blog-ar')}}">@lang('anasayfa.blog')</a></li>
							<li><a href="{{route('human-resource-ar')}}">@lang('anasayfa.insankaynaklari')</a></li>
							<li><a href="{{route('contact-ar')}}">@lang('anasayfa.iletisim')</a></li>
							<li><a href="https://e-katalog.eformaksan.com">الكتالوج الإلكتروني</a
						@endif
                    </ul>
                </div>                      
            </div> 
        </div>
	</div>
                
	<div class="footer-area">
		<div class="container">
			<div class="footer-bottom">
				<div class="row d-flex justify-content-between align-items-center">
					<div class="col-xl-9 col-lg-8">
						<div class="footer-copy-right">
							<span class="font-13">
								&copy;2022 @lang('anasayfa.copyright')
							</span>
						</div>
					</div>            
					<div class="col-xl-3 col-lg-4">
						<ol class="footer-social">
							<li>
								<a href="https://www.instagram.com/eformachine/?hl=tr" target="_blank" aria-label="instagram">
									<img src="{{asset('frontend/images/social/instagram.webp')}}" alt="" width="30" height="30">
								</a>
							</li>
							<li>
								<a href="https://www.facebook.com/efor.nutsroasting.5/" target="_blank" aria-label="facebook">
									<img src="{{asset('frontend/images/social/facebook.webp')}}" alt="" width="30" height="30">
								</a>
							</li>
							<li>
								<a href="https://www.youtube.com/channel/UCpafStYHEBfM-_aZPituvQw?sub_confirmation=1" target="_blank" aria-label="youtube">
									<img src="{{asset('frontend/images/social/youtube.webp')}}" alt="" width="30" height="30">
								</a>
							</li>
							<li>
								<a href="https://tr.linkedin.com/company/eformakine" target="_blank" aria-label="linkedin">
									<img src="{{asset('frontend/images/social/linkedin.webp')}}" alt="" width="30" height="30">
								</a>
							</li>
						</ol>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- /Footer Son -->

<!--========== JS Alanı Başlangıç ==========-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
<!--===============================================================================================-->
<script type="text/javascript" src="{{asset('frontend/vendor/animsition/js/animsition.min.js')}}"></script>
<script type="text/javascript" src="{{asset('frontend/vendor/select2/select2.min.js')}}"></script>
<script type="text/javascript" src="{{asset('frontend/vendor/daterangepicker/daterangepicker.js')}}"></script>
<script type="text/javascript" src="{{asset('frontend/js/main.js?v=0.0.2')}}"></script>
<!--===============================================================================================-->    
@stack('scripts')
<!--===============================================================================================-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js" integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    $(document).ready(function(){
        $('img').lazyload();
    });
</script>

<script>
    jQuery.event.special.touchstart = {
    setup: function( _, ns, handle ) {
        this.addEventListener("touchstart", handle, { passive: !ns.includes("noPreventDefault") });
    }
};
jQuery.event.special.touchmove = {
    setup: function( _, ns, handle ) {
        this.addEventListener("touchmove", handle, { passive: !ns.includes("noPreventDefault") });
    }
};
jQuery.event.special.wheel = {
    setup: function( _, ns, handle ){
        this.addEventListener("wheel", handle, { passive: true });
    }
};
jQuery.event.special.mousewheel = {
    setup: function( _, ns, handle ){
        this.addEventListener("mousewheel", handle, { passive: true });
    }
};
</script>

<!--Canlı Destek Scripti Başlangıç-->
<!--<script type="text/javascript">-->
<!--    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();-->
<!--    (function(){-->
<!--        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];-->
<!--        s1.async=true;-->
<!--        s1.src='https://embed.tawk.to/62d7c3187b967b11799a7279/1g8dd46it';-->
<!--        s1.charset='UTF-8';-->
<!--        s1.setAttribute('crossorigin','*');-->
<!--        s0.parentNode.insertBefore(s1,s0);-->
<!--    })();-->
<!--</script>-->
<!--/Canlı Destek Scripti Son-->

<script src="https://kit.fontawesome.com/d7c94a8867.js" crossorigin="anonymous"></script>
<script>
	function changeLanguage(lang){
        window.location='{{url("change-language")}}/'+lang;
    }
</script>

<script>
    var loadDeferredStyles = function() {
        var addStylesNode = document.getElementById("deferred-styles");
        var replacement = document.createElement("div");
        replacement.innerHTML = addStylesNode.textContent;
        document.body.appendChild(replacement)
        addStylesNode.parentElement.removeChild(addStylesNode);
    };
    var raf = requestAnimationFrame || mozRequestAnimationFrame ||
        webkitRequestAnimationFrame || msRequestAnimationFrame;
    if (raf) raf(function() {
        window.setTimeout(loadDeferredStyles, 0);
    });
    else window.addEventListener('load', loadDeferredStyles);
</script>
<!--===============================================================================================-->