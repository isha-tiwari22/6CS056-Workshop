<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Training Institute</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 35px auto; padding: 0 20px; background: #f5f5f5; color: #222; }
        nav { margin-bottom: 25px; }
        nav a, a { margin-right: 12px; color: #1756a9; }
        .panel { background: white; padding: 22px; border-radius: 8px; margin-bottom: 20px; }
        input, textarea, select { display: block; width: 100%; padding: 9px; margin: 6px 0 15px; box-sizing: border-box; }
        button { padding: 9px 16px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 11px; border: 1px solid #ddd; text-align: left; }
        .success { background: #d9f5df; padding: 12px; margin-bottom: 15px; }
        .error { color: #b00020; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <h1>Training Institute Management</h1>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('courses.index') }}">Courses</a>
    </nav>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="panel error">
            <strong>Please correct these errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>
