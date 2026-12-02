@extends('layouts.app')

@section('title', 'Shulroll')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Shulroll</h1>
        <p>Shulroll is the list of synagogues a family keeps: the rabbi, the nusach, a phone, and whether you are a member.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Directory</a></div>
        <ul><li><strong>Shul</strong> — recorded on each directory row.</li><li><strong>Rabbi</strong> — recorded on each directory row.</li><li><strong>Nusach</strong> — recorded on each directory row.</li><li><strong>Phone</strong> — recorded on each directory row.</li><li><strong>City</strong> — recorded on each directory row.</li><li><strong>Member</strong> — recorded on each directory row.</li><li><strong>Updated</strong> — recorded on each directory row.</li><li><strong>Note</strong> — recorded on each directory row.</li></ul>
    </div>
</section>
@endsection
