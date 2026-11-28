@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Panelridge handles collision repair, paint matching & refinish, dent & PDR, frame & structural pulls, bumper replacements, and insurance estimate support across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['collision-repair','Collision Repair','https://images.unsplash.com/photo-1625047509168-a7026f773de7?auto=format&fit=crop&w=1600&q=80'],
                ['paint-matching','Paint Matching & Refinish','https://images.unsplash.com/photo-1606577924006-27d39b132ae2?auto=format&fit=crop&w=1600&q=80'],
                ['dent-pdr','Dent & PDR','https://images.unsplash.com/photo-1617531653332-bd46c24f2068?auto=format&fit=crop&w=1600&q=80'],
                ['frame-structural','Frame & Structural','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
                ['bumper-plastics','Bumper & Plastics','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['insurance-estimates','Insurance Estimate Support','https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1600&q=80'],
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
