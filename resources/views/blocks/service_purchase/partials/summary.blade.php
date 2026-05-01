{{-- <p class="selected-items-count" id="selected-items-count">{{ count($services) }} item(s)</p> --}}

@if(count($services) > 0)
    <div class="selected-items-summary-list">
        @php
            $selectedservice = getSelectedService($purchaseState);
        @endphp
        <div class="item">
            <p class="title">{{ $selectedservice->name }}</p>
            <p class="price">${{ $selectedservice->price }}</p>
        </div>
    </div>

    <div class="calculation">
@php
    $discount = Session::get('purchase_flow_state.discount');
@endphp
        <div class="coupon-container">
            @if($discount)
                <div class="coupon-discount-item-display">
                    <p class="coupon-title">Coupon Discount</p>
                    <p class="coupon-amount">-${{ number_format($discount, 2) }}</p>
                </div>
            @else
            <button class="display-coupon-input-btn">Add Coupon Code</button>
            <div class="coupon-input" style="display: none;">
                <button class="close-coupon-input">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_2071_20760)">
                            <path d="M18.75 5.25L5.25 18.75" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M18.75 18.75L5.25 5.25" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_2071_20760">
                                <rect width="24" height="24" fill="white"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                </button>
                <input class="coupon-input-field" name="coupon_code" type="text" placeholder="Coupon">
                <button class="apply-coupon-btn btn-primary">Apply</button>
            </div>
            <div id="coupon-message"></div>
            @endif

            <div class="coupon-discount-item" style="display: none;">
                <p class="coupon-title">Coupon Discount</p>
                <p class="coupon-amount">-$0.00</p>
            </div>
        </div>

        <div class="sub-total-item">
            <p class="sub-total">Sub total</p>
            <p class="sub-total-price">${{ number_format($total - Session::get('purchase_flow_state.discount', 0), 2) }}</p>

        </div>

        <div class="tax-item">
            <p class="tax">HST/GST ({{ getVatTax() }}%)</p>
            <p class="tax-price" id="gst">${{ number_format(($total - Session::get('purchase_flow_state.discount', 0)) * getVatTax() / 100, 2) }}</p>
        </div>

        <div class="total-item">
            <p class="total">Total</p>
            <p class="total-price" id="total-price">${{ number_format(($total - Session::get('purchase_flow_state.discount', 0)) + (($total - Session::get('purchase_flow_state.discount', 0)) * getVatTax() / 100), 2) }}</p>
        </div>

        <div class="input-field agree-input mt-16">
            <label class="checkbox-wrapper">
                <input type="checkbox" required name="agree" class="checkbox-input" checked>
                <span class="custom-checkbox">
                    <svg class="checkmark" viewBox="0 0 24 24">
                        <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" fill="none" />
                    </svg>
                </span>
                <span class="label-text">
                    I accept the Terms & Conditions of VisaVerse and consent to the use of my information. I
                    understand that VisaVerse connects users with verified and licensed service providers in
                    compliance with applicable laws.
                    I agree to VisaVerse's <a href="/terms-and-conditions">Terms of Service</a> and <a
                        href="/privacy-policy"> Privacy Policy</a>.
                </span>
            </label>
        </div>
    </div>
@else
    <div class="empty-state">
        <p class="empty-state-message">No services selected. Please choose a service to proceed.</p>
        <a href="" class="btn-primary">Browse Services</a>
    </div>
@endif