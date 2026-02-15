@extends('admin.layout')

@section('admin-title', 'إدارة المخزون')

@section('admin-content')
<div class="card">
    <!-- Site Selector -->
    <form action="{{ route('admin.inventory.index') }}" method="GET" class="filters">
        <div class="form-group">
            <label>اختر الموقع</label>
            <select name="site_id" class="form-control" onchange="this.form.submit()">
                <option value="">-- اختر الموقع --</option>
                @foreach($sites as $site)
                    <option value="{{ $site->id }}" {{ $selectedSiteId == $site->id ? 'selected' : '' }}>{{ $site->name }}</option>
                @endforeach
            </select>
        </div>
    </form>

    @if($selectedSite)
        <div class="card-header">
            <h2>📦 مخزون: {{ $selectedSite->name }}</h2>
        </div>

        <!-- Add/Update Tool Quantity -->
        <div style="background: var(--bg-input); padding: 20px; border-radius: var(--radius-md); margin-bottom: 20px; border: 1px solid var(--border-color);">
            <h3 style="margin-bottom: 16px; font-size: 1rem;">➕ إضافة / تعديل كمية</h3>
            <form action="{{ route('admin.inventory.update') }}" method="POST" class="filters">
                @csrf
                <input type="hidden" name="site_id" value="{{ $selectedSite->id }}">
                <div class="form-group">
                    <label>الأداة</label>
                    <select name="tool_id" class="form-control" required>
                        <option value="">اختر الأداة</option>
                        @foreach($allTools as $tool)
                            <option value="{{ $tool->id }}">{{ $tool->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>الكمية</label>
                    <input type="number" name="quantity" class="form-control" min="0" value="0" required>
                </div>
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-sm">💾 حفظ</button>
                </div>
            </form>
        </div>

        <!-- Current Inventory -->
        @if($siteTools->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <p>لا يوجد مخزون في هذا الموقع</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الأداة</th>
                            <th>الكمية</th>
                            <th>الحالة</th>
                            <th>تعديل سريع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siteTools as $index => $st)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="font-weight: 600;">{{ $st->tool->name }}</td>
                            <td>
                                <span style="font-size: 1.2rem; font-weight: 700; color: var(--accent-blue);">{{ $st->quantity }}</span>
                            </td>
                            <td><span class="badge badge-success">{{ $st->status }}</span></td>
                            <td>
                                <form action="{{ route('admin.inventory.update') }}" method="POST" style="display: flex; gap: 6px; align-items: center;">
                                    @csrf
                                    <input type="hidden" name="site_id" value="{{ $selectedSite->id }}">
                                    <input type="hidden" name="tool_id" value="{{ $st->tool_id }}">
                                    <input type="number" name="quantity" class="form-control" value="{{ $st->quantity }}" min="0" style="width: 80px; padding: 6px 10px;">
                                    <button type="submit" class="btn btn-outline btn-sm">💾</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <p>اختر موقعاً لعرض وإدارة المخزون</p>
        </div>
    @endif
</div>
@endsection
