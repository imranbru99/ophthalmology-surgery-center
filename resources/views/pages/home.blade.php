@extends('layouts.app')

@section('title', 'Cedarvault Ophthalmology Surgery')
@section('meta_description', 'Raleigh outpatient eye surgery with implant lots, laterality checks, and post-op visits on one board - not a stack of OR printouts after discharge.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Cedarvault<br>Ophthalmology Surgery</h1>
        <p>Raleigh outpatient eye surgery with implant lots, laterality checks, and post-op visits on one board - not a stack of OR printouts after discharge.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a surgery consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse surgery services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cedarvault provides cataract and implant surgery pathways, glaucoma procedures, cornea cases, oculoplastic scheduling, refractive consults, and coordinated post-op care across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['surgical-consult','Surgical Consult','Clearance and implant notes before OR day.','https://images.unsplash.com/photo-1516575150278-77136aed6923?auto=format&fit=crop&w=1600&q=80'],
                ['cataract-implant-pathway','Cataract / Implant Pathway','IOL lots tracked with laterality.','https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80'],
                ['post-op-pathway','Post-Op Pathway','Day-one visits scheduled in advance.','https://images.unsplash.com/photo-1532187659160-c854f0a88a8f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why the Triangle chooses Cedarvault</h2>
        <p class="lede">An ophthalmology surgery center that treats clearance, OR blocks, implants, and day-one checks as one case file.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>OR blocks with laterality checks</h3>
                <p>Side, implant, and anesthesia notes stay together.</p>
            </div>
            <div class="panel">
                <h3>Day-one visits already scheduled</h3>
                <p>Post-op windows publish before the patient leaves pre-op.</p>
            </div>
            <div class="panel">
                <h3>ERP-run surgical ops</h3>
                <p>Inventory, invoices, and recovery visits share one system.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Cedarvault ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> OR cases this week</div>
                    <div class="metric"><strong>$410k</strong> Surgical pipeline</div>
                    <div class="metric"><strong>16</strong> Day-one checks</div>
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
