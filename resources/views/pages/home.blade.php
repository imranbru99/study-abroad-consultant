@extends('layouts.app')

@section('title', 'Boundlane Advisors')
@section('meta_description', 'Boundlane Advisors guides Boston students through program selection, visas, and pre-departure planning for study abroad.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Boundlane<br>Advisors</h1>
        <p>Program matching, visa checklists, and pre-departure plans for Boston students — abroad journeys that stay documented from first shortlist to wheels-up.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a study-abroad consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View advising services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Boundlane provides program matching, application coaching, visa document clinics, housing guidance, and pre-departure orientation across Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['program-match-shortlist','Program Match Shortlist','Majors, budget, and host-city fit.','https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80'],
                ['visa-document-clinic','Visa Document Clinic','Checklist-driven embassy prep.','https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1600&q=80'],
                ['pre-departure-orientation','Pre-Departure Orientation','Safety, banking, and arrival week plans.','https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Boston families choose Boundlane</h2>
        <p class="lede">Abroad planning that respects academic calendars — clear shortlists, visa steps, and follow-ups that actually happen.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Programs matched to majors</h3>
                <p>Shortlists balance academics, budget, and host-city fit.</p>
            </div>
            <div class="panel">
                <h3>Visa clinics with checklists</h3>
                <p>Document packs stay tracked so nothing stalls at the embassy.</p>
            </div>
            <div class="panel">
                <h3>ERP-run advising cases</h3>
                <p>Consults, packets, and invoices sync for one clean student record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Boundlane ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open cases</div>
                    <div class="metric"><strong>$76k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> Visa packets</div>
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
        <p class="lede">Practical notes for customers and staff.</p>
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