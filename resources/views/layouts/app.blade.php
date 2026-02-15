<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="نظام إدارة مواقع تاج العمارة للمقاولات - إدارة العمالة والمعدات">
    <title>@yield('title', 'نظام إدارة مواقع تاج العمارة')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-wrapper">

        @if(session()->has('user_id'))
        <nav class="navbar">
            <a href="{{ route('sites.select') }}" class="navbar-brand">
                <img src="{{ asset('images/logo.jpg') }}" alt="تاج العمارة" class="logo-image logo-navbar">
                <span>تاج العمارة</span>
            </a>

            @if(session()->has('selected_site_id'))
            <div class="navbar-site">
                <span class="site-dot"></span>
                <span>{{ session('selected_site_name') }}</span>
            </div>
            @endif

            <div class="navbar-actions">
                @if(session()->has('selected_site_id'))
                <a href="{{ route('sites.select') }}" class="nav-link">
                    🔄 <span>تغيير الموقع</span>
                </a>
                @endif

                @admin
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    ⚙️ <span>لوحة التحكم</span>
                </a>
                @endadmin

                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="nav-link danger">
                        🚪 <span>خروج</span>
                    </button>
                </form>
            </div>
        </nav>
        @endif

        <main class="main-content fade-in">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">❌ {{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>