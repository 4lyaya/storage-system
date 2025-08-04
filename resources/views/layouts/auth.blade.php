<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartTrack Inventory - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .auth-card {
            max-width: 500px;
            margin: 2rem auto;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .auth-header {
            background: #2c3e50;
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1.5rem;
            text-align: center;
        }

        .auth-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .auth-link {
            color: #2c3e50;
            font-weight: 500;
        }

        .auth-link:hover {
            color: #1a252f;
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-laptop-house"></i> SmartTrack Inventory
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="auth-card card">
            <div class="auth-header card-header">
                <i class="fas fa-user-lock auth-icon"></i>
                <h3>@yield('title')</h3>
            </div>
            <div class="card-body p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
