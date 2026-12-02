@extends('layouts.app')

@section('title', 'Dharmaquizzen')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Dharmaquizzen</h1>
        <p>Dharmaquizzen asks one question a new student can answer, stores the source, and the age the question is fair for.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Quiz</a></div>
        <ul><li><strong>Question</strong> — recorded on each quiz row.</li><li><strong>Answer</strong> — recorded on each quiz row.</li><li><strong>Sutta source</strong> — recorded on each quiz row.</li><li><strong>Age</strong> — recorded on each quiz row.</li><li><strong>Points</strong> — recorded on each quiz row.</li><li><strong>Checked</strong> — recorded on each quiz row.</li><li><strong>Explanation</strong> — recorded on each quiz row.</li></ul>
    </div>
</section>
@endsection
