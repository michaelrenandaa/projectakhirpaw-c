<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kost Harmoni</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
    <div class="auth-container">

        <div class="auth-image">
            <h1>@yield('image-title')</h1>
            <p>@yield('image-description')</p>
        </div>

        <div class="auth-form">
            @yield('content')
        </div>

    </div>
</body>

</html>