@extends('layouts.app')

@section('title', 'إرسال تحويل جديد')

@section('content')
<div class="page-header">
    <h1>
        <span class="header-icon">📤</span>
        إرسال تحويل جديد
    </h1>
    <a href="{{ route('transfers.index') }}" class="btn btn-outline btn-sm">← رجوع</a>
</div>

@if($siteTools->isEmpty())
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <p>لا توجد معدات متاحة للتحويل في هذا الموقع</p>
        </div>
    </div>
@elseif($otherSites->isEmpty())
    <div class="card">
        <div class="empty-state">
            <div class="empty-icon">🏗️</div>
            <p>لا توجد مواقع أخرى متاحة للتحويل إليها</p>
        </div>
    </div>
@else
<div class="card">
    <form action="{{ route('transfers.store') }}" method="POST" data-confirm-submit="هل تريد إتمام هذا التحويل؟">
        @csrf

        <div class="form-group">
            <label>الموقع المستلم</label>
            <select name="to_site_id" class="form-control" required>
                <option value="">اختر الموقع</option>
                @foreach($otherSites as $otherSite)
                    <option value="{{ $otherSite->id }}">{{ $otherSite->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="font-weight: 600; color: var(--text-secondary); display: block; margin-bottom: 12px;">المعدات المحولة</label>
            <div id="transfer-items"></div>
            <button type="button" id="add-transfer-item" class="btn btn-outline btn-sm" style="margin-top: 12px;">
                ➕ إضافة أداة
            </button>

            <template id="tool-options-template">
                @foreach($siteTools as $st)
                    <option value="{{ $st->tool_id }}">{{ $st->tool->name }} (متوفر: {{ $st->quantity }})</option>
                @endforeach
            </template>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top: 20px;">
            📤 إرسال التحويل
        </button>
    </form>
</div>
@endif
@endsection
