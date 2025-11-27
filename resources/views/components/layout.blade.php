<html>
<head>
    <title>{{ $title ?? 'Example Website' }}</title>
    <link rel="stylesheet" href="{{ asset('/css/app.css') }}">
</head>
<body>
    <nav><h3>Here</h3></nav>

    <main>
        {{ $slot }}
    </main>

    <footer>
        <hr>
        asdd
    </footer>
</body>
</html>
