@extends('layouts.app')
@section('title', 'Oakdesk')
@section('meta_description', 'Social Media Food Planner is the operating desk Oakdesk uses in Casablanca for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Restaurant</p>
<h1>Social Media Food Planner</h1>
<p>Social Media Food Planner is the operating desk Oakdesk uses in Casablanca for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Oakdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Oakdesk keeps</h2>
<p class="lede">These six books are the operating record for Social Media Food Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Social Media Food Planner</h3><p>Ticket, Table, Covers, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Social Media Food Planner</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Oakdesk</h3><p>Money record, Net, Tax, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Person, Phone, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Social Media Food Planner</h3><p>Supplier, Lead days, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Oakdesk</h3><p>Entry, Follow up, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Oakdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@social-media-food-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@social-media-food-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
