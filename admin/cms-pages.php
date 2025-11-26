<?php
// CMS Page Management
require_once __DIR__ . '/../config.php';
require_admin();

$page_title = "CMS - Page Management";
$success = '';
$error = '';

// Handle page creation/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_page'])) {
    $page_id = (int)($_POST['page_id'] ?? 0);
    $title = sanitize_input($_POST['title'] ?? '');
    $slug = sanitize_input($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? ''; // Allow HTML
    $meta_title = sanitize_input($_POST['meta_title'] ?? '');
    $meta_description = sanitize_input($_POST['meta_description'] ?? '');
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
    if (empty($title) || empty($slug)) {
        $error = 'Title and slug are required';
    } else {
        if ($page_id > 0) {
            // Update existing page
            $sql = "UPDATE cms_pages SET title = ?, slug = ?, content = ?, meta_title = ?, 
                    meta_description = ?, is_published = ?, updated_at = NOW() WHERE id = ?";
            db_query($sql, [$title, $slug, $content, $meta_title, $meta_description, $is_published, $page_id], 'sssssii');
            $success = 'Page updated successfully';
        } else {
            // Create new page
            $sql = "INSERT INTO cms_pages (title, slug, content, meta_title, meta_description, is_published, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
            db_insert($sql, [$title, $slug, $content, $meta_title, $meta_description, $is_published], 'sssssi');
            $success = 'Page created successfully';
        }
    }
}

// Handle page deletion
if (isset($_GET['delete'])) {
    $page_id = (int)$_GET['delete'];
    $sql = "DELETE FROM cms_pages WHERE id = ?";
    db_query($sql, [$page_id], 'i');
    $success = 'Page deleted successfully';
}

// Get all pages
$pages = [];
$sql = "SELECT * FROM cms_pages ORDER BY created_at DESC";
$result = db_query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $pages[] = $row;
    }
}

// Get page for editing
$edit_page = null;
if (isset($_GET['edit'])) {
    $page_id = (int)$_GET['edit'];
    $sql = "SELECT * FROM cms_pages WHERE id = ?";
    $result = db_query($sql, [$page_id], 'i');
    if ($result && $result->num_rows > 0) {
        $edit_page = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title) ?> - <?= SITE_NAME ?></title>
    
    <link rel="shortcut icon" href="<?= asset('admin/assets/img/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('admin/assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('admin/assets/plugins/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('admin/assets/css/style.css') ?>">
    
    <!-- TinyMCE Editor -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
</head>
<body>
    <div class="main-wrapper">
        <?php include __DIR__ . '/includes/header.php'; ?>
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <div class="page-wrapper">
            <div class="content container-fluid">
                
                <div class="page-header">
                    <div class="row">
                        <div class="col-sm-7">
                            <h3 class="page-title">CMS Page Management</h3>
                        </div>
                        <div class="col-sm-5 text-right">
                            <button class="btn btn-primary" data-toggle="modal" data-target="#pageModal">
                                <i class="fas fa-plus"></i> New Page
                            </button>
                        </div>
                    </div>
                </div>
                
                <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= esc($success) ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= esc($error) ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">All Pages</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Slug</th>
                                                <th>Status</th>
                                                <th>Created</th>
                                                <th>Updated</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($pages)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center">No pages found</td>
                                            </tr>
                                            <?php else: ?>
                                            <?php foreach ($pages as $page): ?>
                                            <tr>
                                                <td><?= esc($page['title']) ?></td>
                                                <td><code>/<?= esc($page['slug']) ?></code></td>
                                                <td>
                                                    <span class="badge badge-<?= $page['is_published'] ? 'success' : 'warning' ?>">
                                                        <?= $page['is_published'] ? 'Published' : 'Draft' ?>
                                                    </span>
                                                </td>
                                                <td><?= date('M d, Y', strtotime($page['created_at'])) ?></td>
                                                <td><?= date('M d, Y', strtotime($page['updated_at'])) ?></td>
                                                <td>
                                                    <a href="?edit=<?= $page['id'] ?>" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#pageModal">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="<?= APP_URL ?>/page.php?slug=<?= $page['slug'] ?>" class="btn btn-sm btn-info" target="_blank">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="?delete=<?= $page['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this page?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Page Modal -->
    <div class="modal fade" id="pageModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $edit_page ? 'Edit' : 'New' ?> Page</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="page_id" value="<?= $edit_page['id'] ?? 0 ?>">
                        
                        <div class="form-group">
                            <label>Page Title *</label>
                            <input type="text" name="title" class="form-control" value="<?= esc($edit_page['title'] ?? '') ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>URL Slug *</label>
                            <input type="text" name="slug" class="form-control" value="<?= esc($edit_page['slug'] ?? '') ?>" required>
                            <small class="form-text text-muted">URL: <?= APP_URL ?>/page/<strong id="slug-preview">your-slug</strong></small>
                        </div>
                        
                        <div class="form-group">
                            <label>Content</label>
                            <textarea name="content" id="page-content" class="form-control"><?= $edit_page['content'] ?? '' ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Meta Title (SEO)</label>
                            <input type="text" name="meta_title" class="form-control" value="<?= esc($edit_page['meta_title'] ?? '') ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Meta Description (SEO)</label>
                            <textarea name="meta_description" class="form-control" rows="3"><?= esc($edit_page['meta_description'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="is_published" name="is_published" <?= ($edit_page['is_published'] ?? 0) ? 'checked' : '' ?>>
                                <label class="custom-control-label" for="is_published">Publish Page</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="save_page" class="btn btn-primary">Save Page</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="<?= asset('admin/assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('admin/assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= asset('admin/assets/js/script.js') ?>"></script>
    
    <script>
    // Initialize TinyMCE
    tinymce.init({
        selector: '#page-content',
        height: 400,
        plugins: 'lists link image table code',
        toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
        menubar: false
    });
    
    // Slug preview
    $('input[name="slug"]').on('input', function() {
        $('#slug-preview').text($(this).val() || 'your-slug');
    });
    
    // Auto-open modal if editing
    <?php if ($edit_page): ?>
    $('#pageModal').modal('show');
    <?php endif; ?>
    </script>
</body>
</html>
