<?php include_once __DIR__ . '/includes/header.php'; ?>
<?php
// Async checkout with real-time date selection and automated Paystack/Flutterwave
require_once __DIR__ . '/includes/queries.php';
$payments = require __DIR__ . '/config/payments.php';
$doctor = null;
$scheduled = null;
$amount = 0.0;
$today = date('Y-m-d');
$maxDate = date('Y-m-d', strtotime('+30 days'));

try {
	$pdo = getPDO();
	if (isset($_GET['doctor_id']) && is_numeric($_GET['doctor_id'])) {
		$doctor = getDoctorById($pdo, (int) $_GET['doctor_id']);
	}
	if (!empty($_GET['scheduled']))
		$scheduled = trim($_GET['scheduled']);
	if (!empty($_GET['amount']))
		$amount = (float) $_GET['amount'];
	elseif ($doctor)
		$amount = (float) ($doctor['fees_min'] ?? 0.0);
} catch (Exception $e) {
	$doctor = null;
}

if (!function_exists('esc')) {
	function esc($v)
	{
		return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
	}
}
?>

<body>

	<div class="main-wrapper">
		<?php include_once __DIR__ . '/includes/nav.php'; ?>

		<div class="breadcrumb-bar">
			<div class="container-fluid">
				<div class="row align-items-center">
					<div class="col-md-12 col-12">
						<nav aria-label="breadcrumb" class="page-breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">Checkout</li>
							</ol>
						</nav>
						<h2 class="breadcrumb-title">Checkout</h2>
					</div>
				</div>
			</div>
		</div>

		<div class="content">
			<div class="container">
				<div class="row">
					<div class="col-md-7 col-lg-8">
						<div class="card">
							<div class="card-body">
								<form id="checkout_form" onsubmit="return false;">

									<div class="info-widget">
										<h4 class="card-title">Personal Information</h4>
										<div class="row">
											<div class="col-md-12">
												<div class="form-group card-label">
													<label>Full Name</label>
													<input id="cust_name" class="form-control" type="text"
														placeholder="Enter your full name">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group card-label">
													<label>Email</label>
													<input id="cust_email" class="form-control" type="email"
														placeholder="your@email.com">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group card-label">
													<label>Phone</label>
													<input id="cust_phone" class="form-control" type="tel"
														placeholder="+1 (555) 000-0000">
												</div>
											</div>
										</div>
									</div>

									<div class="appointment-widget">
										<h4 class="card-title">Appointment Details</h4>
										<div class="row">
											<div class="col-md-6">
												<div class="form-group card-label">
													<label>Select Date</label>
													<input id="appt_date" class="form-control" type="date"
														min="<?= esc($today) ?>" max="<?= esc($maxDate) ?>">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group card-label">
													<label>Select Time</label>
													<select id="appt_time" class="form-control">
														<option value="">-- Select Time --</option>
														<option value="09:00:00">09:00 AM</option>
														<option value="09:30:00">09:30 AM</option>
														<option value="10:00:00">10:00 AM</option>
														<option value="10:30:00">10:30 AM</option>
														<option value="11:00:00">11:00 AM</option>
														<option value="11:30:00">11:30 AM</option>
														<option value="14:00:00">2:00 PM</option>
														<option value="14:30:00">2:30 PM</option>
														<option value="15:00:00">3:00 PM</option>
														<option value="15:30:00">3:30 PM</option>
														<option value="16:00:00">4:00 PM</option>
														<option value="16:30:00">4:30 PM</option>
													</select>
												</div>
											</div>
										</div>
									</div>

									<div class="payment-widget">
										<h4 class="card-title">Payment Method</h4>
										<div class="row">
											<div class="col-12">
												<p><strong>Amount:</strong> <span
														id="display_amount"><?= esc(number_format($amount, 2)) ?></span>
													<?= esc($payments['currency']) ?></p>
											</div>
										</div>
										<div class="mt-3">
											<button type="button" id="pay_paystack" class="btn btn-success mr-2">Pay
												with Paystack</button>
											<button type="button" id="pay_flutterwave" class="btn btn-primary">Pay with
												Flutterwave</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>

					<div class="col-md-5 col-lg-4 theiaStickySidebar">
						<div class="card booking-card">
							<div class="card-header">
								<h4 class="card-title">Booking Summary</h4>
							</div>
							<div class="card-body">
								<div class="booking-doc-info">
									<a href="<?= $doctor ? 'doctor-profile.php?id=' . (int) $doctor['id'] : 'doctor-profile.php' ?>"
										class="booking-doc-img">
										<img src="<?= esc($doctor['profile_image'] ?? 'assets/img/doctors/doctor-thumb-02.jpg') ?>"
											alt="User Image">
									</a>
									<div class="booking-info">
										<h4><a
												href="<?= $doctor ? 'doctor-profile.php?id=' . (int) $doctor['id'] : '#' ?>">
												<?php if ($doctor)
													echo 'Dr. ' . esc($doctor['name']);
												else
													echo 'Dr. Name'; ?>
											</a></h4>
										<div class="rating">
											<?php
											if ($doctor) {
												$avg = $doctor['rating_avg'] ?? 0;
												$full = (int) floor($avg);
												for ($i = 0; $i < 5; $i++)
													echo '<i class="fas fa-star' . ($i < $full ? ' filled' : '') . '"></i>';
											}
											?>
										</div>
										<p class="doc-location"><i class="fas fa-map-marker-alt"></i>
											<?= esc($doctor['city'] ?? 'Location') ?></p>
									</div>
								</div>
								<div class="booking-summary">
									<ul class="booking-date">
										<li>Date <span
												id="summary_date"><?= esc($scheduled ? substr($scheduled, 0, 10) : 'Not selected') ?></span>
										</li>
										<li>Time <span
												id="summary_time"><?= esc($scheduled ? substr($scheduled, 11, 5) : '-- : --') ?></span>
										</li>
									</ul>
									<ul class="booking-fee">
										<li>Consulting Fee <span
												id="summary_fee"><?= esc('$' . number_format($amount, 2)) ?></span></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<?php include_once __DIR__ . '/includes/footer.php'; ?>
	</div>

	<script src="assets/js/jquery.min.js"></script>
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
	<script src="assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>
	<script src="assets/js/script.js"></script>

	<script src="https://js.paystack.co/v1/inline.js"></script>
	<script src="https://checkout.flutterwave.com/v3.js"></script>

	<script>
		(function () {
			var paystackKey = <?= json_encode($payments['paystack']['public_key']) ?>;
			var flwKey = <?= json_encode($payments['flutterwave']['public_key']) ?>;
			var baseAmount = <?= json_encode((float) $amount) ?>;
			var currency = <?= json_encode($payments['currency']) ?>;
			var doctorId = <?= json_encode($doctor ? (int) $doctor['id'] : 0) ?>;

			// Update summary when date/time changes
			document.getElementById('appt_date').addEventListener('change', updateSummary);
			document.getElementById('appt_time').addEventListener('change', updateSummary);

			function updateSummary() {
				var date = document.getElementById('appt_date').value;
				var time = document.getElementById('appt_time').value;
				if (date) {
					document.getElementById('summary_date').textContent = date;
					if (time) {
						document.getElementById('summary_time').textContent = time.substring(0, 5);
					}
				}
			}

			function validate() {
				var name = document.getElementById('cust_name').value.trim();
				var email = document.getElementById('cust_email').value.trim();
				var phone = document.getElementById('cust_phone').value.trim();
				var date = document.getElementById('appt_date').value.trim();
				var time = document.getElementById('appt_time').value.trim();

				if (!name || !email) {
					alert('Please provide name and email');
					return null;
				}
				if (!doctorId) {
					alert('Doctor information is missing');
					return null;
				}
				if (!date || !time) {
					alert('Please select appointment date and time');
					return null;
				}

				var scheduledAt = date + ' ' + time;
				return { name: name, email: email, phone: phone, scheduledAt: scheduledAt };
			}

			function postVerify(provider, reference) {
				var info = validate();
				if (!info) return Promise.reject('validation');

				var payload = {
					provider: provider,
					reference: reference,
					doctor_id: doctorId,
					scheduled: info.scheduledAt,
					name: info.name,
					email: info.email,
					phone: info.phone
				};

				return fetch('payments_verify.php', {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify(payload)
				}).then(r => r.json());
			}

			var payBtn = document.getElementById('pay_paystack');
			if (payBtn) {
				payBtn.addEventListener('click', function (e) {
					e.preventDefault();
					var info = validate();
					if (!info) return;

					var txRef = 'doccure_' + Date.now();
					var handler = PaystackPop.setup({
						key: paystackKey,
						email: info.email,
						amount: Math.round(baseAmount * 100),
						currency: currency,
						ref: txRef,
						callback: function (response) {
							postVerify('paystack', response.reference)
								.then(function (res) {
									if (res && res.success) {
										window.location.href = 'booking-success.php?appointment_id=' + encodeURIComponent(res.appointment_id) + '&invoice_id=' + encodeURIComponent(res.invoice_id);
									} else {
										alert('Verification failed: ' + (res.error || 'Unknown error'));
									}
								})
								.catch(function (err) {
									alert('Verify request failed: ' + err);
								});
						},
						onClose: function () { }
					});
					handler.openIframe();
				});
			}

			var flwBtn = document.getElementById('pay_flutterwave');
			if (flwBtn) {
				flwBtn.addEventListener('click', function (e) {
					e.preventDefault();
					var info = validate();
					if (!info) return;

					var txRef = 'doccure_' + Date.now();
					FlutterwaveCheckout({
						public_key: flwKey,
						tx_ref: txRef,
						amount: baseAmount,
						currency: currency,
						payment_options: 'card,ussd,banktransfer',
						customer: {
							email: info.email,
							phonenumber: info.phone,
							name: info.name
						},
						callback: function (data) {
							var reference = data.transaction_id || data.tx_id || data.flw_ref || data.tx_ref || txRef;
							postVerify('flutterwave', reference)
								.then(function (res) {
									if (res && res.success) {
										window.location.href = 'booking-success.php?appointment_id=' + encodeURIComponent(res.appointment_id) + '&invoice_id=' + encodeURIComponent(res.invoice_id);
									} else {
										alert('Verification failed: ' + (res.error || 'Unknown error'));
									}
								})
								.catch(function (err) {
									alert('Verify request failed: ' + err);
								});
						},
						onclose: function () { }
					});
				});
			}
		})();
	</script>

</body>

</html>