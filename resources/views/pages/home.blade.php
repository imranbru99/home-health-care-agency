@extends('layouts.app')

@section('title', 'Kindroot Home Health')
@section('meta_description', 'Skilled nursing, PT/OT, and aide visits in Minneapolis homes — care plans that travel with the clinician and invoices that match the visit log.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Kindroot<br>Home Health</h1>
        <p>Skilled nursing, PT/OT, and aide visits in Minneapolis homes — care plans that travel with the clinician and invoices that match the visit log.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a start-of-care</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore home health services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kindroot delivers skilled nursing, physical and occupational therapy, speech support coordination, home health aide visits, and post-acute follow-ups across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['start-of-care','Start of Care','Assessment and plan kickoff.','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['skilled-nursing','Skilled Nursing','Wounds, meds, monitoring.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['physical-therapy','Physical Therapy','Mobility at home.','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities families choose Kindroot</h2>
        <p class="lede">Home health that treats schedules, OASIS-style notes, and supply kits as one workflow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Start-of-care clarity</h3>
                <p>We confirm orders, goals, and home safety before the first skilled visit.</p>
            </div>
            <div class="panel">
                <h3>Visit logs that bill cleanly</h3>
                <p>Clinician notes and time stamps feed the invoice trail.</p>
            </div>
            <div class="panel">
                <h3>Aide + therapy coordination</h3>
                <p>Nursing, therapy, and aide calendars share one patient file.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Kindroot ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>74</strong> Active episodes</div>
                    <div class="metric"><strong>$180k</strong> Month visits</div>
                    <div class="metric"><strong>28</strong> Field clinicians</div>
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
