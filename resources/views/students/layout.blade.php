<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; color: #222; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #ddd; }
        .btn { display: inline-block; padding: .4rem .8rem; border: 0; border-radius: 4px; background: #2563eb; color: #fff; text-decoration: none; cursor: pointer; font-size: .9rem; }
        .btn-danger { background: #dc2626; }
        .btn-gray { background: #6b7280; }
        .alert { padding: .6rem 1rem; background: #dcfce7; border-radius: 4px; margin: 1rem 0; }
        .error { color: #dc2626; font-size: .85rem; }
        label { display: block; margin-top: .8rem; font-weight: 600; }
        input, select { width: 100%; padding: .5rem; margin-top: .2rem; box-sizing: border-box; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>