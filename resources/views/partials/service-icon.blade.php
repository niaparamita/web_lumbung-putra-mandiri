@if ($service->hasSvgIcon())
    <svg class="ic" aria-hidden="true"><use href="#i-{{ $service->icon }}"/></svg>
@else
    <span aria-hidden="true" style="font-size:26px">{{ $service->icon ?: '•' }}</span>
@endif
