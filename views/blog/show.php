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
                                <li class="breadcrumb-item"><a href="/blog">Blog</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($post['title']) ?></li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title"><?= htmlspecialchars($post['title']) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="blog-content">
                            <?= $post['content'] // Assuming sanitized HTML content ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include dirname(__DIR__) . "/includes/footer.php"; ?>
    </div>
    <script src="/assets/js/jquery.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
</body>
</html>
