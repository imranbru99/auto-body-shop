@extends('layouts.app')

@section('title', 'Panelridge Collision')
@section('meta_description', 'Denver body techs who photograph damage, match paint lots, and track supplements — so insurance timelines and your car finish in the same documented system.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Panelridge<br>Collision</h1>
        <p>Denver body techs who photograph damage, match paint lots, and track supplements — so insurance timelines and your car finish in the same documented system.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a collision estimate</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View body shop services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Panelridge handles collision repair, paint matching & refinish, dent & PDR, frame & structural pulls, bumper replacements, and insurance estimate support across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['collision-repair','Collision Repair','Photo-documented panel and structural work.','https://images.unsplash.com/photo-1625047509168-a7026f773de7?auto=format&fit=crop&w=1600&q=80'],
                ['paint-matching','Paint Matching & Refinish','Lot-tracked color formulas through bake.','https://images.unsplash.com/photo-1606577924006-27d39b132ae2?auto=format&fit=crop&w=1600&q=80'],
                ['dent-pdr','Dent & PDR','Hail and ding repair when finish allows.','https://images.unsplash.com/photo-1617531653332-bd46c24f2068?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Front Range drivers choose Panelridge</h2>
        <p class="lede">A body shop that treats photos, paint codes, and rental coordination as one workflow — not a pile of sticky notes.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Photo estimates first</h3>
                <p>Damage sets upload to the job before metal moves.</p>
            </div>
            <div class="panel">
                <h3>Paint lots logged</h3>
                <p>Color formulas stay on the card through blend and bake.</p>
            </div>
            <div class="panel">
                <h3>Insurance-aware scheduling</h3>
                <p>Supplements and rental days share the ERP calendar.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Panelridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>9</strong> Cars in cycle</div>
                    <div class="metric"><strong>$214k</strong> Collision pipeline</div>
                    <div class="metric"><strong>6</strong> Booth days booked</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
