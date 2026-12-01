@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stateboardcrest offers Syllabus Skills Diagnostic, State Board Math Coaching, Regional Language Block, After-School Study Studio, State Syllabus Cohort, and Parent Progress Review across Lucknow, Kanpur, Allahabad, Varanasi and UP Heartland.</p>
        <div class="grid-3">
            @foreach([
                ['syllabus-skills-diagnostic','Syllabus Skills Diagnostic','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['state-board-math-coaching','State Board Math Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['regional-language-block','Regional Language Block','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['after-school-study-studio','After-School Study Studio','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['state-syllabus-cohort','State Syllabus Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['parent-progress-review','Parent Progress Review','https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
