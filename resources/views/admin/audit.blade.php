@extends('layouts.prime')
@section('title', 'Harakatlar tarixi (Audit Log) — Prime Scholar')
@section('page_title', 'Harakatlar Tarixi (100% Audit Log)')
@section('page_subtitle', 'Kim, qachon, qaysi baho, to\'lov yoki jadvalni o\'zgartirgani soxtalashtirishdan himoyalangan holda yoziladi')

@section('content')
<div class="space-y-5">
    <div class="ps-card p-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <input name="q" value="{{ $search }}" placeholder="Foydalanuvchi yoki amal nomi..." class="ps-input !w-auto flex-1 min-w-[200px] py-2 text-xs">
            <select name="entity" class="ps-input !w-auto py-2 text-xs font-bold">
                <option value="">Barcha obyektlar</option>
                @foreach($entities as $en)
                    <option value="{{ $en }}" @selected($entity === $en)>{{ $en }}</option>
                @endforeach
            </select>
            <button type="submit" class="ps-btn-primary px-4 py-2 text-xs">Filtrlash</button>
        </form>
    </div>

    <div class="ps-card p-5">
        <div class="table-wrapper" tabindex="0" role="region" aria-label="Audit log jadvali">
            <table class="ps-table ps-table-stack">
                <thead>
                    <tr><th>Vaqt</th><th>Foydalanuvchi / Rol</th><th>Amal</th><th>Obyekt</th><th>Oldingi → Yangi qiymat</th><th>IP</th></tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                        <tr>
                            <th class="whitespace-nowrap text-xs">{{ $log->created_at?->format('d.m.Y H:i:s') }}</th>
                            <td data-label="Foydalanuvchi" class="text-xs">
                                <div class="font-bold">{{ $log->user_name }}</div>
                                <div class="text-ink-muted capitalize">{{ $log->user_role }}</div>
                            </td>
                            <td data-label="Amal"><code class="text-xs font-bold bg-indigoBrand-soft text-indigoBrand-dark px-2 py-0.5 rounded-md">{{ $log->action }}</code></td>
                            <td data-label="Obyekt" class="text-xs font-semibold">{{ $log->entity_type }} #{{ $log->entity_id ?? '—' }}</td>
                            <td data-label="O'zgarish" class="text-[11px] font-mono max-w-[340px]">
                                @if($log->old_values_json)
                                    <div class="text-amberTone truncate">Old: {{ json_encode($log->old_values_json, JSON_UNESCAPED_UNICODE) }}</div>
                                @endif
                                @if($log->new_values_json)
                                    <div class="text-emeraldTone truncate">New: {{ json_encode($log->new_values_json, JSON_UNESCAPED_UNICODE) }}</div>
                                @endif
                            </td>
                            <td data-label="IP" class="text-xs font-mono text-ink-muted">{{ $log->ip_address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
