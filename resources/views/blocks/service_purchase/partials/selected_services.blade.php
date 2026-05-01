@foreach($services as $service)
    <div data-key="{{ $service->id }}" data-service-type="{{ $service->type }}" class="service-card seleted">

        <div class="card-content">
            <div class="title-with-price">
                <h4 class="service-title">{{ $service->name }}</h4>
                {{-- @if ($service->children->count() <= 0)
                    <p class="service-pricing">${{ $service->price }}</p>
                @endif --}}
            </div>

            <p class="service-description">{{ $service->description }}</p>
        </div>


    </div>
@endforeach