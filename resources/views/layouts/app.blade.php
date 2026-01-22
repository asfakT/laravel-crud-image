<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel CRUD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand text-light fw-semibold" href="/">Products</a>
        </div>
    </nav>

    @if($message = Session::get('success'))
    <div class="alert alert-success alert-block">
        <strong> {{ $message }}</strong>

    </div>
    @endif

    @yield('main')

</body>

</html>