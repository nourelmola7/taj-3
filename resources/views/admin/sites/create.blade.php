@extends('admin.layout')

@section('admin-title', 'إضافة موقع جديد')
@section('admin-actions')
<a href="{{ route('admin.sites.index') }}" class="btn btn-outline btn-sm">← رجوع</a>
@endsection

@section('admin-content')
<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.sites.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>اسم الموقع</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="أدخل اسم الموقع">
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">💾 إنشاء الموقع</button>
    </form>
</div>
@endsection
