@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Originlane provides green coffee lot offers, sample cuppings, container consolidations, warehouse release, private imports, and origin storytelling kits for Pacific Northwest specialty roasters.</p>
        <div class="grid-3">
            @foreach([
                ['lot-offers','Green Coffee Lot Offers','https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1600&q=80'],
                ['sample-cupping','Sample Cupping Tables','https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1600&q=80'],
                ['container-consolidation','Container Consolidation','https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1600&q=80'],
                ['warehouse-release','Warehouse Release','https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1600&q=80'],
                ['private-import','Private Import Programs','https://images.unsplash.com/photo-1459257868276-5e65389e2722?auto=format&fit=crop&w=1600&q=80'],
                ['origin-story-kit','Origin Story Kits','https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80'],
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
