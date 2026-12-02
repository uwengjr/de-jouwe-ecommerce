@php
    $selectedCountry = current_country();
    $selectedCurrency = current_currency();
@endphp

<div class="modal fade" id="regionCurrencyModal" tabindex="-1" aria-labelledby="regionCurrencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; background-color: #FFFFFF;">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <span class="dj-eyebrow mb-0" id="regionCurrencyModalLabel">REGION &amp; CURRENCY</span>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('region.update') }}" method="POST" class="modal-body p-4 pt-3">
                @csrf

                <!-- Deliver to -->
                <div class="mb-3">
                    <label for="djCountrySelect" class="form-label fw-bold mb-2" style="font-size: 0.85rem; color: #1A1A18;">
                        Deliver to
                    </label>
                    <div class="dj-pill-select-wrap">
                        <span id="djModalFlagPreview" class="d-flex align-items-center flex-shrink-0">
                            {!! dj_flag_svg($selectedCountry['code']) !!}
                        </span>
                        <select name="country" id="djCountrySelect" class="dj-pill-select">
                            @foreach (dj_countries() as $code => $country)
                                <option value="{{ $code }}" {{ $selectedCountry['code'] === $code ? 'selected' : '' }}>
                                    {{ $country['name'] }}
                                </option>
                            @endforeach
                        </select>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1A1A18" stroke-width="2" class="flex-shrink-0" style="pointer-events: none;">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>

                <!-- Currency -->
                <div class="mb-4">
                    <label for="djCurrencySelect" class="form-label fw-bold mb-2" style="font-size: 0.85rem; color: #1A1A18;">
                        Currency
                    </label>
                    <div class="dj-pill-select-wrap">
                        <select name="currency" id="djCurrencySelect" class="dj-pill-select">
                            @foreach (dj_currencies() as $code => $curr)
                                <option value="{{ $code }}" {{ $selectedCurrency === $code ? 'selected' : '' }}>
                                    {{ $curr['label'] }}
                                </option>
                            @endforeach
                        </select>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#1A1A18" stroke-width="2" class="flex-shrink-0" style="pointer-events: none;">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>

                <!-- Save Button -->
                <button type="submit" class="btn w-100 fw-semibold"
                        style="background-color: #1C1B1A; color: #FFFFFF; border-radius: 999px; font-size: 0.9rem; letter-spacing: 0.04em; padding-top: 11px; padding-bottom: 11px;">
                    Save
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectEl = document.getElementById('djCountrySelect');
        const flagPreview = document.getElementById('djModalFlagPreview');
        if (!selectEl || !flagPreview) return;

        const flags = {
            ID: `{!! dj_flag_svg('ID') !!}`,
            SG: `{!! dj_flag_svg('SG') !!}`,
            MY: `{!! dj_flag_svg('MY') !!}`,
            JP: `{!! dj_flag_svg('JP') !!}`,
            US: `{!! dj_flag_svg('US') !!}`
        };

        selectEl.addEventListener('change', function () {
            flagPreview.innerHTML = flags[this.value] || flags.ID;
        });
    });
</script>