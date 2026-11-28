@extends('layouts.app')

@section('title', 'Stridewell Foot & Ankle')
@section('meta_description', 'Foot and ankle care for Denver runners, workers, and weekend hikers — orthotics, procedures, and follow-ups on one ERP chart.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stridewell<br>Foot & Ankle</h1>
        <p>Foot and ankle care for Denver runners, workers, and weekend hikers — orthotics, procedures, and follow-ups on one ERP chart.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a foot consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View podiatry services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stridewell provides sports podiatry, custom orthotics, diabetic foot checks, nail procedures, wound care, and injury rehab across Denver and the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['sports-podiatry','Sports Podiatry','Load-aware plans for runners and hikers.','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['custom-orthotics','Custom Orthotics','Cast-to-dispense tracking with fit notes.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['diabetic-foot-check','Diabetic Foot Check','Routine risk checks with clear education.','https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range patients choose Stridewell</h2>
        <p class="lede">Podiatrists who match treatment to footwear, mileage, and work demands — not generic rest advice alone.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Gait-aware plans</h3>
                <p>We look at shoes, surfaces, and workload before locking a treatment path.</p>
            </div>
            <div class="panel">
                <h3>Orthotic follow-through</h3>
                <p>Cast-to-dispense timelines stay visible so you are not waiting in silence.</p>
            </div>
            <div class="panel">
                <h3>ERP-run clinic</h3>
                <p>Procedures, DME, and invoices sync so the front desk stays accurate.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stridewell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>51</strong> Active plans</div>
                    <div class="metric"><strong>$176k</strong> Pipeline</div>
                    <div class="metric"><strong>38</strong> Orthotic jobs</div>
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
