@extends('layouts.app')
@section('title', 'Boldmill')
@section('meta_description', 'Dublin is where Boldmill put Document Manager Hotel. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Hospitality</p>
<h1>Document Manager Hotel</h1>
<p>Dublin is where Boldmill put Document Manager Hotel. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldmill keeps</h2>
<p class="lede">These six books are the operating record for Document Manager Hotel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Document Manager Hotel</h3><p>Folio, Room, Checked in, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Document Manager Hotel</h3><p>Guest, Folio, Nights, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldmill</h3><p>Money record, Due, Net, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Person, Hourly rate, Hired, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Document Manager Hotel</h3><p>Supplier, Pack quantity, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldmill</h3><p>Entry, Location, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@document-manager-hotel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@document-manager-hotel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
