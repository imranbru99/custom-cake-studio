@extends('layouts.app')

@section('title', 'Layerhaus Cake Studio')
@section('meta_description', 'Wedding tiers, birthday sculptures, and corporate cakes for Twin Cities celebrations — sketches, tasting flights, and delivery windows tracked from consult to cut.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Layerhaus<br>Cake Studio</h1>
        <p>Wedding tiers, birthday sculptures, and corporate cakes for Twin Cities celebrations — sketches, tasting flights, and delivery windows tracked from consult to cut.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a cake consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse cake services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Layerhaus designs wedding cakes, birthday sculptures, tasting flights, corporate tiers, sheet cakes, and timed Twin Cities delivery.</p>
        <div class="grid-3">
            @foreach([
                ['wedding-cake','Wedding Cakes','Sketch-approved tiers with delivery windows.','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80'],
                ['birthday-sculpture','Birthday Sculptures','Character and color-matched celebration cakes.','https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-flight','Tasting Flights','Flavor decisions with allergen cards.','https://images.unsplash.com/photo-1535141192574-5d4897c12636?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Minneapolis chooses Layerhaus</h2>
        <p class="lede">A North Loop studio that treats flavor, structure, and pickup timing as seriously as the final photo.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Design that holds</h3>
                <p>Sketches, tier counts, and structural notes live on the order so bakers and decorators share one plan.</p>
            </div>
            <div class="panel">
                <h3>Tasting with decisions</h3>
                <p>Flights include flavor votes and allergen notes — not a vague maybe later.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bake calendar</h3>
                <p>Consults, bake days, and delivery windows stay visible so nothing misses the event date.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Layerhaus ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open cakes</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>26</strong> Fondant kits</div>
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
