@extends('frontend.main_master')
@section('content')

@php

$footerdetail1 = App\Models\FooterDetails::find(1);
@endphp
<main>
    <div>
<br>
    <br>
    <br>
    <br>
    <br>
    <br>
<h1>Take Away & Delivery Information</h1>	<br>
{{ $footerdetail1->takeaway_delivery_info }}
</div>
</main>