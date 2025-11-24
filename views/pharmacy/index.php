<?php include dirname(__DIR__) . "/includes/header.php"; ?>

<body>
    <div class="main-wrapper">
        <?php include dirname(__DIR__) . "/includes/nav.php"; ?>

        <div class="breadcrumb-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-12 col-12">
                        <nav aria-label="breadcrumb" class="page-breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pharmacy</li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title">Pharmacy Store</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <?php if ($products->isEmpty()): ?>
                        <div class="col-12 text-center"><h3>No products available.</h3></div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="col-md-3 col-sm-6">
                                <div class="card product-card">
                                    <div class="card-body text-center">
                                        <img src="<?= $product->image ?: '/assets/img/products/product.jpg' ?>" class="img-fluid mb-3" style="height: 150px;">
                                        <h4><?= htmlspecialchars($product->name) ?></h4>
                                        <p class="text-muted"><?= htmlspecialchars($product->description) ?></p>
                                        <h5 class="text-primary">$<?= number_format($product->price, 2) ?></h5>
                                        <form action="/pharmacy/add-to-cart" method="POST">
                                            <input type="hidden" name="product_id" value="<?= $product->id ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php include dirname(__DIR__) . "/includes/footer.php"; ?>
    </div>
    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
</body>
</html>
