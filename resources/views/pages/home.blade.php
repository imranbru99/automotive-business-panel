@extends('layouts.app')
@section('title', 'Swiftbarn')
@section('meta_description', 'Swiftbarn\'s Automotive Business Panel is the automotive record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Automotive</p>
<h1>Automotive Business Panel</h1>
<p>Swiftbarn\'s Automotive Business Panel is the automotive record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftbarn keeps</h2>
<p class="lede">These six books are the operating record for Automotive Business Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Automotive Business Panel</h3><p>Job card, Plate, Priority, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Automotive Business Panel</h3><p>Account, Contact, Priority, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftbarn</h3><p>Currency, Late fee, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Phone, Hired, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Automotive Business Panel</h3><p>Supplier SKU, Last cost, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftbarn</h3><p>Location, Witness, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@automotive-business-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@automotive-business-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
