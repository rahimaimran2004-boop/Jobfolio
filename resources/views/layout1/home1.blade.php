<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @include('layout1.header')
    @include('layout1.navbar')
    <div>
        @yield('content')
        </div>
    @include('layout1.footer')
</body>
</html>