@extends('layouts.app')

@section('title', 'Valebench Appraisal')
@section('meta_description', 'Nashville appraisals with field photos, comps, and ERP-tracked delivery dates — so lenders and owners know when the report lands.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Valebench<br>Appraisal</h1>
        <p>Nashville appraisals with field photos, comps, and ERP-tracked delivery dates — so lenders and owners know when the report lands.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order an appraisal</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View appraisal services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Valebench delivers residential purchase, refinance, estate, and light-commercial appraisals with scheduling, photo documentation, and report delivery across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['purchase-appraisal','Purchase Appraisal','Lender-ready reports with photo logs.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['refinance-appraisal','Refinance Appraisal','Clear turnaround for Mid-TN lenders.','https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1600&q=80'],
                ['estate-probate','Estate / Probate','Documentation attorneys can file.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Middle Tennessee picks Valebench</h2>
        <p class="lede">Appraisers who treat photo logs and turnaround SLAs as part of the valuation — not afterthoughts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Photo-first field notes</h3>
                <p>Exterior, interior, and neighborhood shots tied to the order so reviewers see what we saw.</p>
            </div>
            <div class="panel">
                <h3>Comp clarity</h3>
                <p>Comparable sales annotated with adjustments lenders can scan quickly.</p>
            </div>
            <div class="panel">
                <h3>ERP-run orders</h3>
                <p>Intake, site visits, invoices, and delivery live on one job record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Valebench ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open orders</div>
                    <div class="metric"><strong>$86k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Site visits</div>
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
