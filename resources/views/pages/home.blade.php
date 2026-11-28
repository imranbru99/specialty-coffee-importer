@extends('layouts.app')

@section('title', 'Originlane Coffee')
@section('meta_description', 'Green lots, cupping tables, and container ETA clarity for PNW specialty roasters — offers you can reopen, not vanished Slack threads.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Originlane<br>Coffee</h1>
        <p>Green lots, cupping tables, and container ETA clarity for PNW specialty roasters — offers you can reopen, not vanished Slack threads.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a lot offer</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View import services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Originlane provides green coffee lot offers, sample cuppings, container consolidations, warehouse release, private imports, and origin storytelling kits for Pacific Northwest specialty roasters.</p>
        <div class="grid-3">
            @foreach([
                ['lot-offers','Lot Offers','Scored green lots with ETAs.','https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=1600&q=80'],
                ['sample-cupping','Cupping Tables','Sample jars tied to lot IDs.','https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1600&q=80'],
                ['warehouse-release','Warehouse Release','Pick tickets with invoices.','https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why PNW roasters choose Originlane</h2>
        <p class="lede">Importers who treat sample scores and arrival windows as inventory truth — not marketing fluff.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Scored sample sets</h3>
                <p>Cupping notes travel with the offer so roast teams compare apples to apples.</p>
            </div>
            <div class="panel">
                <h3>Container ETA honesty</h3>
                <p>Ocean and warehouse windows sit on the same job as bag counts.</p>
            </div>
            <div class="panel">
                <h3>ERP-run green stock</h3>
                <p>Warehouse bags, sample jars, and invoices stay visible for buyers and ops.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Originlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Open offers</div>
                    <div class="metric"><strong>$410k</strong> Pipeline</div>
                    <div class="metric"><strong>184</strong> Bags in warehouse</div>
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
