@if ($ratesUpdatedAt)
    Update: {{ \Illuminate\Support\Carbon::parse($ratesUpdatedAt)->timezone(config('app.timezone'))->locale('id')->translatedFormat('l, d/m/Y') }}
@endif
