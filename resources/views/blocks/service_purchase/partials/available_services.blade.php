@foreach($servicesTypes as $type)
    <div class="{{ Str::slug($type->name) }}-services services-cards active" data-service-type="{{ $type->name }}">
        @foreach($type->services as $service)
            @php
                $sessionServices = session()->get('selected_services', []);
                $isSelected = in_array($service->id, $sessionServices);
            @endphp
            <div data-key="{{ $service->id }}" data-service-type="{{ $service->type }}" class="service-card {{ $isSelected ? 'seleted' : '' }}" style="{{ $isSelected ? 'display: none' : '' }}">
                <div class="left">
                    <button class="select-button"></button>
                </div>
                <div class="right">
                    <div class="card-content">
                        <h4 class="service-title">{{ $service->name }}</h4>
                        <p class="service-description">{{ $service->description }}</p>
                    </div>
                    <p class="service-pricing">${{ $service->price }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endforeach