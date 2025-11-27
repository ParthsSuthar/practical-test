<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'My App' }}</title>

    <style>
        body { 
            font-family: Arial; 
            background: #eef2f3; 
            margin: 0; 
            padding: 0;
        }
        .container {
            width: 30%;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            margin-bottom: 15px;
            text-align: center;
        }
        input, button {
            width: 95%;
            padding: 12px;
            margin: 10px auto;
            font-size: 16px;
        }
        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
        }
        button:hover {
            background: #0056b3;
        }
        .error { color: red; margin-top: 10px; }
        .success { color: green; margin-top: 10px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ session('error') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        </script>
    @endif
    <div class="container">

        <h2>{{ $title ?? '' }}</h2>

        @yield('content')

    </div>
</body>
</html>