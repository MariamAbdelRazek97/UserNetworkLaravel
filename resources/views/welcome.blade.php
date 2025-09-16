<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello</title>
    @vite("resources/css/app.css")
</head>
<body class="text-center py-12 px-8">
    <p>welcome to our project</p>
    <a href="/Users" class="btn mt-4">Find All users</a>
</body>
</html>