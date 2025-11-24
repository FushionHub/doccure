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
                                <li class="breadcrumb-item active" aria-current="page">Blog</li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title">Latest Medical Insights</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container">
                <div class="row">
                    <?php if (empty($posts)): ?>
                        <div class="col-12 text-center">
                            <h3>No posts found.</h3>
                        </div>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title"><a href="/blog/<?= htmlspecialchars($post['slug']) ?>"><?= htmlspecialchars($post['title']) ?></a></h4>
                                        <p class="card-text"><?= substr(strip_tags($post['content']), 0, 100) ?>...</p>
                                        <a href="/blog/<?= htmlspecialchars($post['slug']) ?>" class="btn btn-primary btn-sm">Read More</a>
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
