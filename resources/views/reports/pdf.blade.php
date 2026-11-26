<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 28px 30px 44px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #0f172a; }
        .head { border-bottom: 3px solid #059669; padding-bottom: 8px; margin-bottom: 12px; }
        .head table { width: 100%; border: 0; } .head td { border: 0; padding: 0; vertical-align: top; }
        h1 { font-size: 15px; margin: 0; } h2 { font-size: 13px; margin: 0; color: #059669; text-align: right; }
        .muted { color: #64748b; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #059669; color: #fff; padding: 6px 5px; text-align: left; font-size: 8.5px; }
        table.data td { padding: 5px; border-bottom: 1px solid #e2e8f0; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .r { text-align: right; }
        tfoot td { font-weight: bold; background: #ecfdf5 !important; border-top: 2px solid #059669; }
        .foot { position: fixed; bottom: -26px; left: 0; right: 0; font-size: 8px; color: #94a3b8; text-align: center; }
        .sign { margin-top: 26px; width: 100%; } .sign td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
<div class="head">
    <table><tr>
        <td><h1>{{ setting('school_name') }}</h1><div class="muted">{{ setting('school_address') }}</div><div class="muted">Telp. {{ setting('school_phone') }} · {{ setting('school_email') }}</div></td>
        <td><h2>{{ strtoupper($title) }}</h2><div class="muted" style="text-align:right">{{ $subtitle }}</div></td>
    </tr></table>
</div>

<table class="data">
    <thead><tr>@foreach ($columns as $c)<th class="{{ ($c['align'] ?? '') === 'right' ? 'r' : '' }}">{{ $c['label'] }}</th>@endforeach</tr></thead>
    <tbody>
    @foreach ($rows as $row)
        <tr>@foreach ($columns as $c)<td class="{{ ($c['align'] ?? '') === 'right' ? 'r' : '' }}">{{ report_cell($c['type'] ?? 'text', $row[$c['key']] ?? '') }}</td>@endforeach</tr>
    @endforeach
    </tbody>
    @if (! empty($totals) && count($rows))
        <tfoot><tr>@foreach ($columns as $c)<td class="{{ ($c['align'] ?? '') === 'right' ? 'r' : '' }}">{{ isset($totals[$c['key']]) ? report_cell($c['type'] ?? 'text', $totals[$c['key']]) : '' }}</td>@endforeach</tr></tfoot>
    @endif
</table>

<table class="sign"><tr><td></td><td>{{ setting('school_city') }}, {{ now()->translatedFormat('d F Y') }}<br>Kepala Sekolah,<br><br><br><br><b><u>{{ setting('headmaster_name') }}</u></b><br>NIP {{ setting('headmaster_nip') }}</td></tr></table>
<p class="muted" style="margin-top:10px">Dicetak {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }} · {{ count($rows) }} baris</p>
<div class="foot">{{ config('app.name') }} · {{ setting('school_name') }}</div>
</body>
</html>
