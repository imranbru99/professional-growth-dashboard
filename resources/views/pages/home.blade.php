@extends('layouts.app')
@section('title', 'Cleargate')
@section('meta_description', 'Cleargate in Riyadh: For professional services in Riyadh, Cleargate uses Professional Growth Dashboard instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Professional services</p>
<h1>Professional Growth Dashboard</h1>
<p>Cleargate in Riyadh: For professional services in Riyadh, Cleargate uses Professional Growth Dashboard instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cleargate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cleargate keeps</h2>
<p class="lede">These six books are the operating record for Professional Growth Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Growth Dashboard</h3><p>Matter, Client, Balance, Approved</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Growth Dashboard</h3><p>Account, Contact, Reference, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cleargate</h3><p>Money record, Paid, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Person, Station, Review, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Growth Dashboard</h3><p>Item, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cleargate</h3><p>Location, Follow up, What happened, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cleargate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-growth-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-growth-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
