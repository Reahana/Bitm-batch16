<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <title>Document</title>
</head>
<body>

    <nav class="navbar navbar-expand navbar-dark bg-dark">
        <div class="container">
        <a href="" class="navbar-brand">My Project</a>
            <ul class="navbar-nav">
                <li><a href="" class="nav-link">Home</a></li>
                <li><a href="" class="nav-link">About</a></li>
                <li><a href="" class="nav-link">Contact</a></li>
            </ul>
        </div>
    </nav>
    <section class="py-5 bg-success-subtle">
        <div class="row">
            <?php foreach ($products as $product) { ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="<?php echo $product['image']; ?>" alt="">
                    <div class="card-body">
                        <h4><?php echo $product['name']; ?></h4>
                        <p>Price: Tk <?php echo $product['price']; ?></p>
                        <a href="" class="btn btn-success">Details</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>

    </section>

    <script src="./assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>