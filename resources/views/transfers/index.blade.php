@extends('layouts.app')

@section('title', 'التحويلات')

@section('content')
<div class="page-header">
    <h1>
        <span class="header-icon">🔄</span>
        التحويلات
    </h1>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('transfers.create') }}" class="btn btn-primary btn-sm">📤 إرسال تحويل جديد</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm">← رجوع</a>
    </div>
</div>

<!-- Incoming Transfers -->
@if($incoming->count() > 0)
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <h2>
            <span class="card-title-icon" style="background: var(--gradient-green);">📥</span>
            تحويلات واردة ({{ $incoming->count() }})
        </h2>
    </div>

    @foreach($incoming as $transfer)
    <div class="transfer-card">
        <div class="transfer-header">
            <div class="transfer-sites">
                <span>{{ $transfer->fromSite->name }}</span>
                <span class="transfer-arrow">←</span>
                <span style="color: var(--accent-green); font-weight: 700;">{{ $site->name }}</span>
            </div>
            <span class="badge badge-warning">⏳ في الانتظار</span>
        </div>

        <div class="transfer-items-list">
            @foreach($transfer->items as $item)
            <div class="item-row">
                <span>{{ $item->tool->name }}</span>
                <span style="font-weight: 700;">{{ $item->quantity }}</span>
            </div>
            @endforeach
        </div>

        <div style="margin-top: 16px; display: flex; justify-content: space-between; align-items: center;">
            <small style="color: var(--text-muted);">
                بواسطة: {{ $transfer->creator->username }} | {{ $transfer->created_at->format('Y/m/d H:i') }}
            </small>
            <form action="{{ route('transfers.receive', $transfer) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success btn-sm" data-confirm="هل تريد تأكيد استلام هذا التحويل؟">
                    ✅ تأكيد الاستلام
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif

<!-- Outgoing Transfers -->
<div class="card">
    <div class="card-header">
        <h2>
            <span class="card-title-icon" style="background: var(--gradient-amber);">📤</span>
            التحويلات الصادرة
        </h2>
    </div>

    @if($outgoing->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📤</div>
            <p>لا توجد تحويلات صادرة</p>
        </div>
    @else
        @foreach($outgoing as $transfer)
        <div class="transfer-card">
            <div class="transfer-header">
                <div class="transfer-sites">
                    <span style="color: var(--accent-blue); font-weight: 700;">{{ $site->name }}</span>
                    <span class="transfer-arrow">→</span>
                    <span>{{ $transfer->toSite->name }}</span>
                </div>
                @if($transfer->status === 'pending')
                    <span class="badge badge-warning">⏳ في الانتظار</span>
                @elseif($transfer->status === 'received')
                    <span class="badge badge-success">✅ تم الاستلام</span>
                @else
                    <span class="badge badge-danger">❌ ملغي</span>
                @endif
            </div>

            <div class="transfer-items-list">
                @foreach($transfer->items as $item)
                <div class="item-row">
                    <span>{{ $item->tool->name }}</span>
                    <span style="font-weight: 700;">{{ $item->quantity }}</span>
                </div>
                @endforeach
            </div>

            <small style="color: var(--text-muted); display: block; margin-top: 8px;">
                {{ $transfer->created_at->format('Y/m/d H:i') }}
                @if($transfer->received_at)
                    | تم الاستلام: {{ $transfer->received_at->format('Y/m/d H:i') }}
                @endif
            </small>
        </div>
        @endforeach
    @endif
</div>
@endsection
