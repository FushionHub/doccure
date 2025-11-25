<?php include "includes/header.php"; ?>
<?php
// Load invoices from database
require_once __DIR__ . '/includes/queries.php';
$invoices = [];
$error = null;

try {
    $pdo = getPDO();
    // Fetch all invoices with related appointment and doctor info
    $invoices = getInvoices($pdo, null, null, 50);
} catch (Exception $e) {
    $error = $e->getMessage();
}

function esc($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function getStatusBadge($status) {
    $colors = ['paid' => 'success', 'unpaid' => 'warning', 'draft' => 'info', 'refunded' => 'danger'];
    $color = $colors[$status] ?? 'secondary';
    return '<span class="badge badge-' . $color . '">' . esc($status) . '</span>';
}
?>

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <?php include "includes/nav.php"; ?>
        <!-- /Header -->

        <!-- Breadcrumb -->
        <div class="breadcrumb-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-12 col-12">
                        <nav aria-label="breadcrumb" class="page-breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Invoices</li>
                            </ol>
                        </nav>
                        <h2 class="breadcrumb-title">Invoices</h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Breadcrumb -->

        <!-- Page Content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">

                        <!-- Invoice Card -->
                        <div class="card card-table">
                            <div class="card-header">
                                <h4 class="card-title float-left mt-2">Payment Invoices</h4>
                                <div class="text-right">
                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                        <label class="btn btn-outline-primary active">
                                            <input type="radio" name="filter" value="all" checked> All
                                        </label>
                                        <label class="btn btn-outline-primary">
                                            <input type="radio" name="filter" value="paid"> Paid
                                        </label>
                                        <label class="btn btn-outline-primary">
                                            <input type="radio" name="filter" value="unpaid"> Unpaid
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Invoice Table -->
                            <div class="table-responsive">
                                <table class="table table-hover table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>Invoice ID</th>
                                            <th>Patient Name</th>
                                            <th>Doctor</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($invoices)): ?>
                                            <?php foreach ($invoices as $inv): ?>
                                                <tr>
                                                    <td>
                                                        <a href="invoice-view.php?id=<?= (int)$inv['id'] ?>">
                                                            #INV-<?= sprintf('%04d', $inv['id']) ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <h2 class="table-avatar">
                                                            <span><?= esc(($inv['patient_first'] ?? '') . ' ' . ($inv['patient_last'] ?? '')) ?></span>
                                                            <?php if (!empty($inv['patient_email'])): ?>
                                                                <br><small class="text-muted"><?= esc($inv['patient_email']) ?></small>
                                                            <?php endif; ?>
                                                        </h2>
                                                    </td>
                                                    <td><?= esc('Dr. ' . ($inv['doctor_first'] ?? 'N/A') . ' ' . ($inv['doctor_last'] ?? '')) ?></td>
                                                    <td>$<?= number_format($inv['amount'], 2) ?></td>
                                                    <td><?= getStatusBadge($inv['status']) ?></td>
                                                    <td><?= esc(date('d M Y', strtotime($inv['issued_at'] ?? 'now'))) ?></td>
                                                    <td class="text-right">
                                                        <div class="table-action">
                                                            <a href="invoice-view.php?id=<?= (int)$inv['id'] ?>" class="btn btn-sm bg-info-light">
                                                                <i class="far fa-eye"></i> View
                                                            </a>
                                                            <a href="javascript:void(0);" class="btn btn-sm bg-primary-light print-invoice" data-id="<?= (int)$inv['id'] ?>">
                                                                <i class="fas fa-print"></i> Print
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    No invoices found. 
                                                    <?php if ($error): ?>
                                                        <br><small><?= esc($error) ?></small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /Invoice Table -->

                        </div>
                        <!-- /Invoice Card -->

                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Content -->

        <!-- Footer -->
        <?php include "includes/footer.php"; ?>
        <!-- /Footer -->

    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="assets/js/jquery.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>

    <script>
    // Simple print functionality
    document.querySelectorAll('.print-invoice').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var invoiceId = this.getAttribute('data-id');
            window.open('invoice-view.php?id=' + invoiceId + '&print=1', '_blank');
        });
    });

    // Filter functionality
    document.querySelectorAll('input[name="filter"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            var filter = this.value;
            var rows = document.querySelectorAll('tbody tr');
            rows.forEach(function(row) {
                if (filter === 'all') {
                    row.style.display = '';
                } else {
                    var statusBadge = row.querySelector('.badge');
                    if (statusBadge && statusBadge.textContent.toLowerCase() === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    });
    </script>

</body>

</html>
