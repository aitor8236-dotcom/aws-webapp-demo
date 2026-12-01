
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | AWS-WebApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; color: #263247; }
        .sidebar {
            min-height: 100vh;
            background: #17243a;
            color: white;
        }
        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px;
            border-radius: 8px;
        }
        .sidebar a:hover { background: #293b57; color: white; }
        .brand { font-size: 21px; font-weight: bold; }
        .content { padding: 35px; }
        .card { border: 0; border-radius: 12px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar p-4">
            <div class="brand mb-5">AWS-WebApp</div>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('customers.index') }}">Clientes</a>
            <a href="{{ route('customers.create') }}">Novo cliente</a>
        </aside>

        <main class="col-md-10 content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
