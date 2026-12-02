@extends('user.layouts.master')

@section('main-content')
 <!-- DataTales Example -->

 <div class="container">
      <div class="row">
        <aside class="col-12 col-md-4 col-lg-3">
          <div id="left-block">
            <div class="block-item" data-type="member-menu">
              <div class="block-item-title">
                <span>Kullanıcı Menüsü</span>
                <i class="fas fa-angle-down"></i>
              </div>
              
              <div class="block-item-content">
                <ul class="member-block">
                <li class="member-block-title">
                    <strong>Hoş Geldiniz</strong>
                    <span><strong> </strong></span>
                  </li>
                  
                  <li class="member-block-sub-title">Hesabım</li>
                  <li>
                    <a href="{{route('user-profile')}}" title="Üye Bilgilerim">
                      <i class="left-icons fa fa-user"></i>
                      Üye Bilgilerim
                    </a>
                  </li>

                  <li>
                    <a href="{{route('user.order.index')}}" title="Siparişlerim">
                      <i class="left-icons fas fa-clipboard-list"></i>
                      Siparişlerim
                    </a>
                  </li>

                  <li>
                    <a href="{{route('user.productreview.index')}}" title="Yorumlarım">
                      <i class="left-icons fa fa-comments"></i>
                      Yorumlarım
                    </a>
                  </li>

                  <li>
                    <a href="{{route('user.post-comment.index')}}" title="Blog Yorumlarım">
                      <i class="left-icons fa fa-commenting"></i>
                      Blog Yorumlarım
                    </a>
                  </li>
                  
                  <li>
                    <a href="{{route('user.havale-bildirim.index')}}" title="Havale Bildirim Formu">
                      <i class="left-icons fas fa-envelope"></i>
                      Havale Bildirim Formu
                    </a>
                  </li>
                
                  <li>
                    <a href="{{route('user.logout')}}" title="Güvenli Çıkış">
                      <i class="left-icons fas fa-sign-out-alt"></i>
                      <strong>Güvenli Çıkış</strong>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </aside>
        
        <section class="col-12 col-md-8 col-lg-9">
          <div class="card shadow mb-4">
            <div class="row">
              <div class="col-md-12">
                @include('backend.layouts.notification')
              </div>
            </div>
            
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary float-left">Havale Bildirim Formu</h6>
            </div>
          </div>

          <div class="card">
            <h5 class="card-header">Havale Bildirimi Yap</h5>
            <div class="card-body">
              <form action="" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group">
                  <label for="comment">Bilgi:</label>
                  <textarea name="comment" id="" cols="20" rows="10" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Bildirim Yap</button>
              </form>
            </div>
          </div>
        </section>
      </div>
    </div>

 
@endsection

@push('styles')
  <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
  <style>
      div.dataTables_wrapper div.dataTables_paginate{
          display: none;
      }
  </style>
@endpush

@push('scripts')

  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
  <script>
      $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
          $('.dltBtn').click(function(e){
            var form=$(this).closest('form');
              var dataID=$(this).data('id');
              // alert(dataID);
              e.preventDefault();
              swal({
                    title: "Emin Misin?",
                    text: "Silinen veriler tekrar kurtarılamaz!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                       form.submit();
                    } else {
                        swal("Veriler silinemedi!");
                    }
                });
          })
      })
  </script>
@endpush
