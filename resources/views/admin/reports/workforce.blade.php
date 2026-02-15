@extends('admin.layout')

@section('admin-title', 'تقارير العمالة')

@section('admin-content')
<div class="card">
    <form action="{{ route('admin.reports.workforce') }}" method="GET" class="filters">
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
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary btn-sm">🔍 بحث</button>
        </div>
    </form>

    @if($records->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <p>لا توجد سجلات مطابقة</p>
        </div>
    @else
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>الموقع</th>
                        <th>عمال</th>
                        <th>حرفيين</th>
                        <th>الإجمالي</th>
                        <th>المسجل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                    <tr>
                        <td>{{ $record->date->format('Y/m/d') }}</td>
                        <td style="font-weight: 600;">{{ $record->site->name }}</td>
                        <td>
                            <span style="font-weight: 700; color: var(--accent-blue);">{{ $record->workers_count }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: var(--accent-green);">{{ $record->craftsmen_count }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 800; color: var(--accent-amber);">{{ $record->workers_count + $record->craftsmen_count }}</span>
                        </td>
                        <td>{{ $record->creator->username }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $records->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
