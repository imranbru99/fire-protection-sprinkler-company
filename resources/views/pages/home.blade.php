@extends('layouts.app')

@section('title', 'Redlatch Fire Protection')
@section('meta_description', 'Atlanta sprinkler crews who install, inspect, and restore systems with device counts and impairment tags on the ERP job — wet, dry, and preaction work for commercial and multi-family.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Redlatch<br>Fire Protection</h1>
        <p>Atlanta sprinkler crews who install, inspect, and restore systems with device counts and impairment tags on the ERP job — wet, dry, and preaction work for commercial and multi-family.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a sprinkler inspect</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View fire protection services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Redlatch handles new sprinkler installs, tenant fit-out modifications, quarterly/annual inspections, repairs, impairment management, and backflow coordination across Metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['new-sprinkler-install','New Sprinkler Install','Design-assist installs with device inventories.','https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1600&q=80'],
                ['itm-inspection','ITM Inspection','Quarterly and annual routes with deficiency logs.','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['impairment-response','Impairment Response','24/7 tags and restore tracking.','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Metro Atlanta picks Redlatch</h2>
        <p class="lede">Fire protection teams who treat inspections, impairments, and parts as one documented system — not a binder in the riser room.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Device inventories</h3>
                <p>Heads, valves, and gauges are counted and tagged on the job record.</p>
            </div>
            <div class="panel">
                <h3>Impairment response</h3>
                <p>24/7 tags and fire-watch notes keep owners audit-ready.</p>
            </div>
            <div class="panel">
                <h3>ERP-run ITM</h3>
                <p>Inspection, testing, and maintenance share one calendar.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Redlatch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Active ITM routes</div>
                    <div class="metric"><strong>$356k</strong> Install pipeline</div>
                    <div class="metric"><strong>18</strong> Impairments closed</div>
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
