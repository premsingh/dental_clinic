<article class="content-card {{ $cardType === 'testimonial' ? 'testimonial-card' : '' }}">
    @if($item->image_path)
        <div class="content-card-image">
            <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">
        </div>
    @elseif($cardType !== 'testimonial')
        <div class="content-card-placeholder" aria-hidden="true"><span>M<span>+</span></span></div>
    @endif
    <div class="content-card-body">
        @if($cardType === 'testimonial')
            @if($item->rating)<div class="rating" aria-label="{{ $item->rating }} out of 5 stars">@for($star = 0; $star < $item->rating; $star++)<span aria-hidden="true">★</span>@endfor</div>@endif
            <span class="eyebrow">PATIENT EXPERIENCE</span>
            <blockquote>“{{ $item->description }}”</blockquote>
            <p class="card-title">{{ $item->title }}</p>
        @else
            @if($item->category)<span class="card-subtitle">{{ $item->category }}</span>@endif
            @if($item->subtitle)<span class="card-subtitle">{{ $item->subtitle }}</span>@endif
            <h3>{{ $item->title }}</h3>
            @if($item->description)<p>{{ $item->description }}</p>@endif
            @if($cardType === 'treatment')
                <a class="text-link treatment-card-link" href="{{ route('treatments.show', $item) }}">Read about this treatment <span aria-hidden="true">→</span></a>
            @elseif($cardType === 'service')
                <a class="text-link treatment-card-link" href="{{ route('services.show', $item) }}">Explore this service <span aria-hidden="true">→</span></a>
            @endif
            @if($cardType === 'staff' && $item->relationLoaded('services') && $item->services->isNotEmpty())
                <p class="service-tags">Services: {{ $item->services->pluck('title')->join(', ') }}</p>
            @endif
        @endif
    </div>
</article>
