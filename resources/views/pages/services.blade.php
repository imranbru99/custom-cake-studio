@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Layerhaus designs wedding cakes, birthday sculptures, tasting flights, corporate tiers, sheet cakes, and timed Twin Cities delivery.</p>
        <div class="grid-3">
            @foreach([
                ['wedding-cake','Wedding Cake Design','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80'],
                ['birthday-sculpture','Birthday Sculpture Cake','https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-flight','Tasting Flight','https://images.unsplash.com/photo-1535141192574-5d4897c12636?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-tier','Corporate Tier Cake','https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80'],
                ['sheet-cake','Sheet Cake Order','https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1600&q=80'],
                ['timed-delivery','Timed Cake Delivery','https://images.unsplash.com/photo-1621303837174-89787a7d4729?auto=format&fit=crop&w=1600&q=80'],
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
