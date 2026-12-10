@extends('layouts.app')
@section('content')
<div class="thanks-acc-section">
    <div class="container">
        <div class="inner-thanks">
             <h1 class="thankyou-heading">PCTEL Cable Configurator</h1>
            <div class="thumb_add">
                 <span class="thum-ico">
                    <i class="fa-solid fa-circle-check"></i> 
                </span><h2>Thank you!</h2>
                <p class="thankyou-content">Your request has been received. A PCTEL sales representative will be in touch with you soon.</p>
                <a href="{{route('user.home')}}" class="cmn-btn">Configure Another Cable</a>
            </div>
        </div>
   </div>
</div>
@endsection