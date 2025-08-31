@extends('frontend.main_master')
@section('content')

@php

$footerdetail1 = App\Models\FooterDetails::find(1);
@endphp
<main>
    <div class="container margin_60_40">
        <br><br><br>
<h1>Terms and conditions for the customers.</h1>	<br>
{!! $footerdetail1->terms_condition !!}
</div>
</main>