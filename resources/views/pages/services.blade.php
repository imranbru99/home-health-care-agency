@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kindroot delivers skilled nursing, physical and occupational therapy, speech support coordination, home health aide visits, and post-acute follow-ups across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['start-of-care','Start of Care','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['skilled-nursing','Skilled Nursing','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['physical-therapy','Physical Therapy','https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80'],
                ['occupational-therapy','Occupational Therapy','https://images.unsplash.com/photo-1505751172876-fa1943b3ac2c?auto=format&fit=crop&w=1600&q=80'],
                ['home-health-aide','Home Health Aide','https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1600&q=80'],
                ['recertification-visit','Recertification Visit','https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1600&q=80'],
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
