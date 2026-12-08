@php($licenseNo = \App\Models\Setting::get('license_number'))
@if ($licenseNo)
    @if (($variant ?? '') === 'footer')
        <a class="ft-badge" href="{{ route('about') }}#izin"><svg class="ic"><use href="#i-award"/></svg><span><b>Berizin Bank Indonesia (KUPVA BB)</b><br>No. {{ $licenseNo }}</span></a>
    @elseif (($variant ?? '') === 'pill')
        <a class="license-pill" href="{{ route('about') }}#izin"><svg class="ic"><use href="#i-award"/></svg>Berizin Bank Indonesia · KUPVA BB</a>
    @endif
@endif
