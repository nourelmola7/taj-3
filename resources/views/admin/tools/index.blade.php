@extends('admin.layout')

@section('admin-title', 'إدارة الأدوات')
@section('admin-actions')
<a href="{{ route('admin.tools.create') }}" class="btn btn-primary btn-sm">➕ أداة جديدة</a>
@endsection

@section('admin-content')
<div class="card">
    @if($tools->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🔧</div>
            <p>لا توجد أدوات</p>
        </div>
    @else
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الأداة</th>
                        <th>QR</th>
                        <th>المواقع</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tools as $tool)
                    <tr>
                        <td>{{ $tool->id }}</td>
                        <td style="font-weight: 600;">{{ $tool->name }}</td>
                        <td>
                            @if($tool->has_qr)
                                <span class="badge badge-success">نعم</span>
                            @else
                                <span class="badge badge-info">لا</span>
                            @endif
                        </td>
                        <td>{{ $tool->site_tools_count }} موقع</td>
                        <td>
                            <div style="display: flex; gap: 6px;">
                                <a href="{{ route('admin.tools.edit', $tool) }}" class="btn btn-outline btn-sm">✏️ تعديل</a>
                                <form action="{{ route('admin.tools.destroy', $tool) }}" method="POST" data-confirm-submit="هل تريد حذف الأداة '{{ $tool->name }}'؟">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️ حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
