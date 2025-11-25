<?php include "includes/header.php"; ?>
<?php
// Load invoice detail from database
require_once __DIR__ . '/includes/queries.php';
$invoice = null;
$error = null;
$printMode = isset($_GET['print']) && $_GET['print'] == '1';

try {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception('Invoice ID is required');
    }
    
    $pdo = getPDO();
    $invoice = getInvoiceById($pdo, (int)$_GET['id']);
    
    if (!$invoice) {
        throw new Exception('Invoice not found');
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

function esc($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <?php if (!$printMode): ?>
            <?php include "includes/nav.php"; ?>

            <!-- Breadcrumb -->
            <div class="breadcrumb-bar">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-md-12 col-12">
                            <nav aria-label="breadcrumb" class="page-breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                    <li class="breadcrumb-item"><a href="invoices.php">Invoices</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Invoice View</li>
                                </ol>
                            </nav>
                            <h2 class="breadcrumb-title">Invoice</h2>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumb -->
        <?php endif; ?>

        <!-- Page Content -->
        <div class="content">
            <div class="container">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Error!</strong> <?= esc($error) ?>
                    </div>
                    <a href="invoices.php" class="btn btn-primary">Back to Invoices</a>
                <?php elseif ($invoice): ?>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">

                                    <!-- Invoice Header -->
                                    <div class="invoice-header">
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="invoice-logo">
                                                    <img src="assets/img/logo.png" alt="logo" />
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="invoice-details">
                                                    <h3 class="text-uppercase">Invoice #<?= sprintf('%04d', $invoice['id']) ?></h3>
                                                    <p class="invoice-details-item">
                                                        <span>Date:</span> <?= esc(date('d M Y', strtotime($invoice['issued_at'] ?? 'now'))) ?>
                                                    </p>
                                                    <p class="invoice-details-item">
                                                        <span>Status:</span> 
                                                        <span class="badge badge-<?= ($invoice['status'] === 'paid' ? 'success' : ($invoice['status'] === 'unpaid' ? 'warning' : 'info')) ?>">
                                                            <?= esc(strtoupper($invoice['status'])) ?>
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <hr />

                                        <!-- Invoice From/To -->
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div>
                                                    <strong>Doccure Healthcare Services</strong>
                                                    <p class="text-muted">
                                                        3556 Beech Street<br>
                                                        San Francisco, California, CA 94108<br>
                                                        +1 315 369 5943<br>
                                                        doccure@example.com
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 text-sm-right">
                                                <strong>Bill To:</strong>
                                                <p class="text-muted">
                                                    <?= esc(($invoice['patient_first'] ?? '') . ' ' . ($invoice['patient_last'] ?? '')) ?><br>
                                                    <?= esc($invoice['patient_email'] ?? '') ?><br>
                                                    <?= esc($invoice['patient_phone'] ?? '') ?>
                                                </p>
                                            </div>
                                        </div>
                                        <hr />
                                    </div>
                                    <!-- /Invoice Header -->

                                    <!-- Invoice Items -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Description</th>
                                                            <th>Duration</th>
                                                            <th class="text-right">Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <strong>Consultation with Dr. <?= esc(($invoice['doctor_first'] ?? 'N/A') . ' ' . ($invoice['doctor_last'] ?? '')) ?></strong>
                                                                <p class="text-muted">
                                                                    Appointment Date: <?= esc(date('d M Y H:i', strtotime($invoice['scheduled_at'] ?? 'now'))) ?>
                                                                </p>
                                                            </td>
                                                            <td><?= esc(($invoice['duration_minutes'] ?? 30) . ' minutes') ?></td>
                                                            <td class="text-right"><strong>$<?= number_format($invoice['amount'], 2) ?></strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /Invoice Items -->

                                    <!-- Invoice Total -->
                                    <div class="row">
                                        <div class="col-md-6 col-lg-9"></div>
                                        <div class="col-md-6 col-lg-3">
                                            <div class="table-responsive">
                                                <table class="table table-clear">
                                                    <tbody>
                                                        <tr>
                                                            <td class="left">
                                                                <strong>Subtotal:</strong>
                                                            </td>
                                                            <td class="right">$<?= number_format($invoice['amount'], 2) ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="left">
                                                                <strong>Tax:</strong>
                                                            </td>
                                                            <td class="right">$0.00</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="left">
                                                                <strong class="text-uppercase">Total:</strong>
                                                            </td>
                                                            <td class="right text-uppercase">
                                                                <strong>$<?= number_format($invoice['amount'], 2) ?></strong>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /Invoice Total -->

                                    <!-- Invoice Notes -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="alert alert-info">
                                                <strong>Note:</strong>
                                                Payment Method: <?= esc($invoice['notes'] ?? 'Online') ?>
                                                <?php if ($invoice['paid_at']): ?>
                                                    <br>Paid Date: <?= esc(date('d M Y H:i', strtotime($invoice['paid_at']))) ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /Invoice Notes -->

                                    <!-- Action Buttons -->
                                    <?php if (!$printMode): ?>
                                        <hr />
                                        <div class="text-right">
                                            <button type="button" class="btn btn-primary" onclick="window.print()">
                                                <i class="fas fa-print"></i> Print Invoice
                                            </button>
                                            <a href="invoices.php" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left"></i> Back to Invoices
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>
            </div>
        </div>
        <!-- /Page Content -->

        <!-- Footer -->
        <?php if (!$printMode): ?>
            <?php include "includes/footer.php"; ?>
        <?php endif; ?>

    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="assets/js/jquery.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>

    <?php if ($printMode): ?>
    <script>
    window.onload = function() {
        window.print();
    };
    </script>
    <?php endif; ?>

</body>

</html>
