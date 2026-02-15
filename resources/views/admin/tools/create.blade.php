@extends('admin.layout')

@section('admin-title', 'إضافة أداة جديدة')
@section('admin-actions')
<a href="{{ route('admin.tools.index') }}" class="btn btn-outline btn-sm">← رجوع</a>
@endsection

@section('admin-content')
<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.tools.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>اسم الأداة</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="أدخل اسم الأداة">
        </div>

        <div class="form-group">
            <label class="checkbox-group">
                <input type="checkbox" name="has_qr" value="1" {{ old('has_qr') ? 'checked' : '' }}>
                <span>يوجد QR كود</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">💾 إضافة الأداة</button>
    </form>
</div>
@endsection
