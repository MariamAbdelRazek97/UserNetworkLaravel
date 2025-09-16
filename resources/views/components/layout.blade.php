<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Network</title>
    @vite("resources/css/app.css")
</head>
<body>
    @if (session('success'))
        <div id="flash" class="bg-green-50 text-green-500 p-4 text-center font-bold">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('flash').style.display = 'none';
            }, 3000);
        </script>
    @endif
    <header>
        <nav>
            <h1>Social Network</h1>
            <a href="{{ route('Users.index') }}">All Users</a>
            <a href="{{ route('Users.create') }}">Create User</a>
        </nav>
    </header>
    <main class="container">{{ $slot }}</main>
</body>
</html>