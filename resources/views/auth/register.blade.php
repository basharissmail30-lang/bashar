<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | Menswear</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f0e9;
            font-family: Arial, sans-serif;
        }

        .register-box {
            max-width: 480px;
            margin: 60px auto;
            padding: 35px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px #00000015;
        }

        .brand {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #252525;
        }

        .btn-dark {
            background: #252525;
            padding: 12px;
        }

        .form-control {
            padding: 12px;
        }
    </style>
</head>

<body>

    <div class="register-box">

        <div class="brand">MENSWEAR.</div>

        <h3 class="text-center mt-4">Create Account</h3>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <p class="text-center text-muted">
            Join our men's fashion community
        </p>

        <form action="{{ route('register.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password"
                    required>
            </div>

            <button type="submit" class="btn btn-dark w-100">
                Create Account
            </button>

        </form>

        <p class="text-center mt-4">
            Already have an account?
            <a href="{{ route('login') }}">Sign in</a>
        </p>

    </div>

</body>

</html>
