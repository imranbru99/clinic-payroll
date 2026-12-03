@extends('layouts.app')
@section('title', 'Quarryyard')
@section('meta_description', 'Open Quarryyard when the clinic in Madrid needs Clinic Payroll handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Healthcare</p>
<h1>Clinic Payroll</h1>
<p>Open Quarryyard when the clinic in Madrid needs Clinic Payroll handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarryyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarryyard keeps</h2>
<p class="lede">These six books are the operating record for Clinic Payroll. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Payroll</h3><p>Pay period, Worker, Hours, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Payroll</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarryyard</h3><p>Reference, Receipt sent, Late fee, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Language, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Payroll</h3><p>Supplier SKU, Pack quantity, Contract until, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarryyard</h3><p>Location, Follow up, Visible to the team, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarryyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-payroll.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-payroll.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
