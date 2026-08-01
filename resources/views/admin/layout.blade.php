<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>EduTask Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body{
            background:#f8f9fa;
            overflow-x:hidden;
        }

        .sidebar-link{
            transition:.2s;
            border-radius:8px;
        }

        .sidebar-link:hover{
            background:#0d6efd !important;
            color:#fff !important;
            transform:translateX(5px);
        }

        .sidebar-link i{
            width:22px;
        }

        .content{
            margin-left:280px;
            min-height:100vh;
            padding:30px;
        }

    </style>

</head>

<body>

    @include('admin.sidebar')

    <main class="content">

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>