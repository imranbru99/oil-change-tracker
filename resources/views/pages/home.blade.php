@extends('layouts.app')
@section('title', 'Anchorbarn')
@section('meta_description', 'Oil Change Tracker is the operating desk Anchorbarn uses in Jakarta for automotive work: customers, stock, money, and the people on the garage.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Automotive</p>
<h1>Oil Change Tracker</h1>
<p>Oil Change Tracker is the operating desk Anchorbarn uses in Jakarta for automotive work: customers, stock, money, and the people on the garage.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchorbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchorbarn keeps</h2>
<p class="lede">These six books are the operating record for Oil Change Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Oil Change Tracker</h3><p>Job card, Plate, Priority, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Oil Change Tracker</h3><p>Account, Contact, Priority, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchorbarn</h3><p>Reference, Chase on, Receipt sent, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Phone, Hired, Station, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Oil Change Tracker</h3><p>Supplier SKU, Last cost, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchorbarn</h3><p>Witness, Cost impact, Time, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchorbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@oil-change-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@oil-change-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
