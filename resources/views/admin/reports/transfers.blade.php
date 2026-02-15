@extends('admin.layout')

@section('admin-title', 'تقارير التحويلات')

@section('admin-content')
<div class="card">
    <form action="{{ route('admin.reports.transfers') }}" method="GET" class="filters">
        <div class="form-group">
            <label>من تاريخ</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>
        <div class="form-group">
            <label>إلى تاريخ</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
        <div class="form-group">
            <label>الموقع</label>
            <select name="site_id" class="form-control">
                <option value="">جميع المواقع</option>
                @foreach($sites as $site)
                    <option value="{{ $site->id }}" {{ request('site_id') == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>الحالة</label>
            <select name="status" class="form-control">
                <option value="">الكل</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>معلق</option>
                <option value="received" {{ request('status') === 'received' ? 'selected' : '' }}>مستلم</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
            </select>
        </div>
        <div class="form-group">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary btn-sm">🔍 بحث</button>
        </div>
    </form>

    @if($transfers->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🔄</div>
            <p>لا توجد تحويلات مطابقة</p>
        </div>
    @else
        @foreach($transfers as $transfer)
        <div class="transfer-card">
            <div class="transfer-header">
                <div class="transfer-sites">
                    <span>{{ $transfer->fromSite->name }}</span>
                    <span class="transfer-arrow">→</span>
                    <span>{{ $transfer->toSite->name }}</span>
                </div>
                @if($transfer->status === 'pending')
                    <span class="badge badge-warning">⏳ معلق</span>
                @elseif($transfer->status === 'received')
                    <span class="badge badge-success">✅ مستلم</span>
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
                بواسطة: {{ $transfer->creator->username }}
                | تاريخ: {{ $transfer->created_at->format('Y/m/d H:i') }}
                @if($transfer->received_at)
                    | استلام: {{ $transfer->received_at->format('Y/m/d H:i') }}
                @endif
            </small>
        </div>
        @endforeach

        <div class="pagination">
            {{ $transfers->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
