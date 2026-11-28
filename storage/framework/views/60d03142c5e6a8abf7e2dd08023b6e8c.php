<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MENSWEAR | Men's Fashion</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f7f5f0;
            font-family: Arial, sans-serif;
            color: #252525;
        }

        /* Navbar */
        .navbar {
            background: #202020;
            padding: 18px 0;
        }

        .navbar-brand {
            color: white;
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .navbar-brand:hover {
            color: #d6c3a5;
        }

        .nav-link {
            color: white;
            margin: 0 10px;
        }

        .nav-link:hover {
            color: #d6c3a5;
        }

        /* Hero */
        .hero {
            background: #ded6c8;
            padding: 75px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 45px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .hero p {
            color: #555;
            font-size: 18px;
        }

        /* Categories */
        .category-link {
            display: inline-block;
            padding: 10px 22px;
            margin: 5px;
            border: 1px solid #252525;
            border-radius: 25px;
            color: #252525;
            text-decoration: none;
            transition: 0.3s;
        }

        .category-link:hover {
            background: #252525;
            color: white;
        }

        /* Product Cards */
        .product-card {
            background: white;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px #00000015;
        }

        .product-image {
            width: 100%;
            height: 310px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-category {
            color: #888;
            font-size: 13px;
        }

        .product-price {
            font-size: 20px;
            font-weight: bold;
        }

        .btn-shop {
            background: #252525;
            color: white;
            border-radius: 0;
            padding: 10px 20px;
        }

        .btn-shop:hover {
            background: #b49b78;
            color: white;
        }

        footer {
            background: #202020;
            color: white;
            padding: 25px;
            text-align: center;
            margin-top: 70px;
        }

        .button {
            background-color: rgb(94, 182, 94);
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
            border-radius: 16px;

        }

        .button1 {
            background-color: rgb(132, 0, 255);
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
            border-radius: 16px;
        }

        .button2 {
            background-color: rgb(255, 30, 0);
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
            border-radius: 16px;

        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="/products">
                MENSWEAR.
            </a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#all">All Products</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#classic">Classic</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#casual">Casual</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sport">Sport</a>
                    </li>
                </ul>

                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <button type="submit" class="btn btn-outline-light">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero">
        <div class="container">

            <h1>MEN'S FASHION</h1>

            <p class="mt-3">
                Discover Your Style. Define Your Elegance.
            </p>

            <a href="#all" class="btn btn-dark px-4 py-2 mt-3">
                Explore Collection
            </a>

        </div>
    </section>


    <!-- Categories -->
    <div class="container text-center mt-5">

        <h3 class="mb-4">Shop By Category</h3>

        <a href="#classic" class="category-link">Classic</a>
        <a href="#casual" class="category-link">Casual</a>
        <a href="#sport" class="category-link">Sport</a>

    </div>


    <!-- Products -->
    <div class="container mt-5" id="all">

        <h2 class="text-center mb-5">Our Collection</h2>

        <div class="row g-4">
            <a class="button" href="<?php echo e(route('create')); ?>">add</a>

            <?php $__currentLoopData = $res; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <!-- Classic -->
                <div class="col-lg-4 col-md-6" id="classic">
                    <div class="product-card">

                        <img src="<?php echo e(url($item->imagepath)); ?>" class="product-image" alt="Classic Shirt">

                        <div class="product-info">
                            <span class="product-category"><?php echo e($item->name); ?></span>
                        </div>
                        <div style="text-align: center; padding:2ex">
                            <a class="button1" href="">edit</a>

                        </div>
                        
                        <div style="text-align: center">
                            <a class="button2" href="">delete</a>
                        </div>

                    </div>


                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>


    <!-- Footer -->
    <footer>
        <h4>MENSWEAR.</h4>
        <p class="mb-0">Style Is A Way To Say Who You Are.</p>
        <small>© 2026 MENSWEAR. All Rights Reserved.</small>
    </footer>



</body>

</html>
<?php /**PATH C:\xampp\htdocs\mens-fashion\resources\views/products/index.blade.php ENDPATH**/ ?>