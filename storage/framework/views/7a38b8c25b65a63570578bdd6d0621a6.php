
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Menswear</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f0e9;
            font-family: Arial, sans-serif;
        }

        .login-box {
            max-width: 450px;
            margin: 80px auto;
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

        .form-control {
            padding: 12px;
        }

        .btn-dark {
            background: #252525;
            padding: 12px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <div class="brand">MENSWEAR.</div>

    <h3 class="text-center mt-4">Welcome Back</h3>

    <p class="text-center text-muted">
        Sign in to continue shopping
    </p>

    <form action="<?php echo e(route('login.store')); ?>" method="POST">

        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email"
                   class="form-control"
                   placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password"
                   class="form-control"
                   placeholder="Enter your password" required>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo e($error); ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-dark w-100">
            Sign In
        </button>

    </form>

    <p class="text-center mt-4">
        Don't have an account?
        <a href="<?php echo e(route('register')); ?>">Create Account</a>
    </p>

</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\mens-fashion\resources\views/auth/login.blade.php ENDPATH**/ ?>