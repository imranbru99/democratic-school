@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Democrest offers Voice & Choice Skills Diagnostic, Project Math Coaching, Civic Literacy Block, NW Couch Homework Lab, Council Learner Cohort, and Facilitator Progress Review across Portland, Beaverton, Lake Oswego, Hillsboro & Greater Portland.</p>
        <div class="grid-3">
            @foreach([
                ['voice-choice-skills-diagnostic','Voice & Choice Skills Diagnostic','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['project-math-coaching','Project Math Coaching','https://images.unsplash.com/photo-1546410531-4882f4e546f0?auto=format&fit=crop&w=1600&q=80'],
                ['civic-literacy-block','Civic Literacy Block','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['nw-couch-homework-lab','NW Couch Homework Lab','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['council-learner-cohort','Council Learner Cohort','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
                ['facilitator-progress-review','Facilitator Progress Review','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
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
