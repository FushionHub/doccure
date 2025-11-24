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
                                <li class="breadcrumb-item active" aria-current="page">Pricing Plans</li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title">Doctor Subscription Plans</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container">
                <div class="row">
                    <?php foreach ($plans as $plan): ?>
                        <div class="col-md-4">
                            <div class="card pricing-card">
                                <div class="card-body">
                                    <h3 class="card-title text-center"><?= htmlspecialchars($plan['name']) ?></h3>
                                    <h2 class="text-center text-primary">
                                        $<?= number_format($plan['price_usd'], 2) ?> <small>/mo</small><br>
                                        <small class="text-muted">₦<?= number_format($plan['price_ngn'], 2) ?></small>
                                    </h2>
                                    <hr>
                                    <ul class="list-unstyled">
                                        <?php 
                                        $features = explode(',', $plan['features']);
                                        foreach ($features as $feature): ?>
                                            <li><i class="fas fa-check text-success"></i> <?= trim(htmlspecialchars($feature)) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <form action="/doctor/subscribe" method="POST">
                                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                                        <div class="form-group">
                                            <select name="gateway" class="form-control">
                                                <option value="paystack">Pay with Paystack (NGN)</option>
                                                <option value="flutterwave">Pay with Flutterwave (USD/NGN)</option>
                                            </select>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-block">Choose Plan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php include dirname(__DIR__) . "/includes/footer.php"; ?>
    </div>
    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
</body>
</html>
