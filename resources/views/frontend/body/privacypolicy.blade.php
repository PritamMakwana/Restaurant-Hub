@extends('frontend.main_master')
@section('content')

@php

$footerdetail1 = App\Models\FooterDetails::find(1);
@endphp
<main>
    <div class="container margin_60_40">
    <br>
    <br>
    <br>
<h1>Privacy Policy</h1>	<br>
{!! $footerdetail1->privacy_policy !!}
</div>
</main>