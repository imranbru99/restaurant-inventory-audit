@extends('layouts.app')
@section('title', 'Brightdesk')
@section('meta_description', 'In Dublin, Brightdesk runs Restaurant Inventory Audit as the daily book of the kitchen, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Restaurant</p>
<h1>Restaurant Inventory Audit</h1>
<p>In Dublin, Brightdesk runs Restaurant Inventory Audit as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightdesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Inventory Audit. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Inventory Audit</h3><p>SKU, Bin, On hand, Barcode</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Inventory Audit</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightdesk</h3><p>Money record, Due, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Person, Hourly rate, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Inventory Audit</h3><p>Supplier, Last cost, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightdesk</h3><p>Entry, Location, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-inventory-audit.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-inventory-audit.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
