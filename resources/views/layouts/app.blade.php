<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Pastebin')</title>
</head>

<body>
    <header>
        <h1>Laravel Pastebin</h1>

        <nav style="margin-bottom: 15px;">
            <a href="/">Create paste</a> |
            <a href="/pastes">Recent pastes</a>
        </nav>

        <hr>
    </header>

    <main>
        <x-alert type="error" :message="session('error')" />
        <x-alert type="success" :message="session('success')" />
        @if ($errors->any())
            <x-alert type="error" :message="$errors->first()" />
        @endif
        @yield('content')
    </main>
</body>

</html>