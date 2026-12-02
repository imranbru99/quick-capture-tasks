@extends('layouts.app')

@section('title', 'Inboxdrop')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Inboxdrop</h1>
        <p>Inboxdrop catches a raw phrase before it is sorted, then marks it processed or left raw.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Inbox</a>
        </div>
        <ul><li><strong>Raw phrase</strong> — stored on each Quick Capture Tasks record.</li><li><strong>Source</strong> — stored on each Quick Capture Tasks record.</li><li><strong>Processed</strong> — stored on each Quick Capture Tasks record.</li><li><strong>Where it went</strong> — stored on each Quick Capture Tasks record.</li></ul>
    </div>
</section>
@endsection
