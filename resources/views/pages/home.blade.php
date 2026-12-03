@extends('layouts.app')
@section('title', 'Fieldroom')
@section('meta_description', 'Busan is where Fieldroom put Education Analytics. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Education</p>
<h1>Education Analytics</h1>
<p>Busan is where Fieldroom put Education Analytics. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldroom keeps</h2>
<p class="lede">These six books are the operating record for Education Analytics. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Education Analytics</h3><p>Learner code, Course, Fee balance, Balance</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Education Analytics</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldroom</h3><p>Currency, Due, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Phone, Hours this week, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Education Analytics</h3><p>Ships from, Currency, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldroom</h3><p>Owner, Follow up, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@education-analytics.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@education-analytics.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
