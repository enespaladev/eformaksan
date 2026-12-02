@extends('backend.layouts.master')

@section('main-content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
           @include('backend.layouts.notification')
        </div>
    </div>
    <h5 class="card-header">Mail Ayarları</h5>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('mailsettings.update')}}" method="post">
                        @csrf
                        <div class="form-group">
                            <div class="col-md-12">
                                <select class="form-control aiz-selectpicker mb-2 mb-md-0" name="mail_transport" onchange="checkMailDriver()">
                                    <option value="sendmail" @if ($mail->mail_transport == "sendmail") selected @endif>SendMail</option>
                                    <option value="smtp" @if ($mail->mail_transport == "smtp") selected @endif>SMTP</option>
                                    <option value="mailgun" @if ($mail->mail_transport == "mailgun") selected @endif>Mailgun</option>
                                </select>
                            </div>
                        </div>
                        <div id="smtp">
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Sunucu Adresi</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_host"value="{{$mail->mail_host }}" placeholder="MAIL_HOST">
                                </div>
                            </div>
    
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Port</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_port" value="{{$mail->mail_port}}" placeholder="MAIL PORT">
                                </div>
                            </div>
    
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Kullanıcı Adı</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_username" value="{{$mail->mail_username}}" placeholder="MAIL USERNAME">
                                </div>
                            </div>
    
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Şifre</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_password" value="{{$mail->mail_password}}" placeholder="MAIL PASSWORD">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Şifreleme Tipi</label>
                                </div>
                                <div class="col-md-12">
                                    <select name="mail_encryption" class="form-control select2 form-select" data-placeholder="Choose one">
                                        <option value="tls" {{ $mail->mail_encryption == 'tls' ? 'selected' : '' }}>TLS</option>
                                        <option value="ssl" {{ $mail->mail_encryption == 'ssl' ? 'selected' : '' }}>SSL </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Gönderilecek Adres</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_from" value="{{$mail->mail_from}}" placeholder="MAIL FROM ADDRESS">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-3">
                                    <label class="col-from-label">Mail Gönderilirken Kullanılacak İsim</label>
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="mail_name"  value="{{$mail->mail_name}}" placeholder="MAIL_FROM_NAME">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-3">
                                <label class="col-from-label">Mail Sunucu Durumu</label>
                            </div>
                            <div class="col-md-12">
                                <select name="status" class="form-control">
                                    <option value="active" {{(($mail->status=='active')? 'selected' : '')}}>Aktif</option>
                                    <option value="inactive" {{(($mail->status=='inactive')? 'selected' : '')}}>Pasif</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-12 mb-0">
                            <button type="submit" class="btn btn-info create-btn">Kaydet</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
        .card{
            border-radius: 20px !important;
            padding: 10px;
        }
        .card-header{
            border-bottom: 0 !important;
        }
        .btn-info{
            color: #fff;
            background-color: #36b9cc !important;
            border-color: #36b9cc !important;
        }
        .btn-info:hover{
            color: #36b9cc;
            background-color: #fff !important;
            border-color: #36b9cc !important;
        }
    </style>
@endpush