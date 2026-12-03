@extends('layouts.app')
@section('title', 'Summitandco')
@section('meta_description', 'Addis Ababa is where Summitandco put Weekly Clinic Review. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Healthcare</p>
<h1>Weekly Clinic Review</h1>
<p>Addis Ababa is where Summitandco put Weekly Clinic Review. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitandco keeps</h2>
<p class="lede">These six books are the operating record for Weekly Clinic Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Clinic Review</h3><p>Chart, Clinician, Fee, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Clinic Review</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitandco</h3><p>Reference, Chase on, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Phone, Hours this week, Active, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Clinic Review</h3><p>Supplier SKU, Last cost, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitandco</h3><p>Witness, Minutes, Time, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-clinic-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-clinic-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
