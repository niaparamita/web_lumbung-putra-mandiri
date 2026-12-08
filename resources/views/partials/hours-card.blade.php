@php($todayIndex = match (now(config('app.timezone'))->dayOfWeekIso) { 6 => 1, 7 => 2, default => 0 })
<div class="card card-grad" style="padding:24px 28px">
    <div style="display:flex;flex-wrap:wrap;gap:8px 16px;justify-content:space-between;align-items:center">
        <h3 style="display:flex;gap:10px;align-items:center"><svg class="ic"><use href="#i-clock"/></svg>Jam Operasional</h3>
        @if ($openStatus)
            <span @class(['status', 'open' => $openStatus['open'], 'closed' => ! $openStatus['open']])>{{ $openStatus['text'] }}</span>
        @endif
    </div>
    <table class="hours">
        @foreach ($hours as $i => $row)
            <tr @class(['today' => $i === $todayIndex])><td>{{ $row['label'] }}@if ($i === $todayIndex) <span class="muted small">(hari ini)</span>@endif</td><td>{{ $row['hours'] ?? 'Tutup' }}</td></tr>
        @endforeach
    </table>
    @if (filled(\App\Models\Setting::get('hours_note')))
        <p class="small muted" style="margin-top:12px">{{ \App\Models\Setting::get('hours_note') }}</p>
    @endif
</div>
