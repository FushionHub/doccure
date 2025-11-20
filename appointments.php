<?php include "includes/header.php"; ?>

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
								<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">Appointments</li>
							</ol>
						</nav>
						<h2 class="breadcrumb-title">Appointments</h2>
					</div>
				</div>
			</div>
		</div>
		<!-- /Breadcrumb -->

		<!-- Page Content -->
		<div class="content">
			<div class="container-fluid">

				<div class="row">
					<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">

						<!-- Profile Sidebar -->
						<div class="profile-sidebar">
							<div class="widget-profile pro-widget-content">
								<div class="profile-info-widget">
									<a href="#" class="booking-doc-img">
										<img src="assets/img/doctors/doctor-thumb-02.jpg" alt="User Image">
									</a>
									<div class="profile-det-info">
										<h3>Dr. Darren Elder</h3>

										<div class="patient-details">
											<h5 class="mb-0">BDS, MDS - Oral & Maxillofacial Surgery</h5>
										</div>
									</div>
								</div>
							</div>
							<div class="dashboard-widget">
								<nav class="dashboard-menu">
									<ul>
										<li>
											<a href="doctor-dashboard.html">
												<i class="fas fa-columns"></i>
												<span>Dashboard</span>
											</a>
										</li>
										<li class="active">
											<a href="appointments.html">
												<i class="fas fa-calendar-check"></i>
												<span>Appointments</span>
											</a>
										</li>
										<li>
											<a href="my-patients.html">
												<i class="fas fa-user-injured"></i>
												<span>My Patients</span>
											</a>
										</li>
										<li>
											<a href="schedule-timings.html">
												<i class="fas fa-hourglass-start"></i>
												<span>Schedule Timings</span>
											</a>
										</li>
										<li>
											<a href="invoices.html">
												<i class="fas fa-file-invoice"></i>
												<span>Invoices</span>
											</a>
										</li>
										<li>
											<a href="reviews.html">
												<i class="fas fa-star"></i>
												<span>Reviews</span>
											</a>
										</li>
										<li>
											<a href="chat-doctor.html">
												<i class="fas fa-comments"></i>
												<span>Message</span>
												<small class="unread-msg">23</small>
											</a>
										</li>
										<li>
											<a href="doctor-profile-settings.html">
												<i class="fas fa-user-cog"></i>
												<span>Profile Settings</span>
											</a>
										</li>
										<li>
											<a href="social-media.html">
												<i class="fas fa-share-alt"></i>
												<span>Social Media</span>
											</a>
										</li>
										<li>
											<a href="doctor-change-password.html">
												<i class="fas fa-lock"></i>
												<span>Change Password</span>
											</a>
										</li>
										<li>
											<a href="index-2.html">
												<i class="fas fa-sign-out-alt"></i>
												<span>Logout</span>
											</a>
										</li>
									</ul>
								</nav>
							</div>
						</div>
						<!-- /Profile Sidebar -->

					</div>

					<div class="col-md-7 col-lg-8 col-xl-9">
						<div class="appointments">

							<!-- Appointment List -->
							<?php
							// Load DB helpers and query appointments
							require_once __DIR__ . '/includes/queries.php';
							try {
								$pdo = getPDO();
								// Optional: filter by doctor id if provided in GET
								$doctorId = isset($_GET['doctor_id']) ? (int) $_GET['doctor_id'] : null;
								$appointments = getAppointments($pdo, $doctorId, 50);
							} catch (Exception $e) {
								$appointments = [];
							}

							if (!empty($appointments)):
								foreach ($appointments as $appt):
									$patientName = htmlspecialchars(($appt['patient_first'] ?? '') . ' ' . ($appt['patient_last'] ?? ''));
									$patientImage = htmlspecialchars($appt['patient_image'] ?: 'assets/img/patients/patient.jpg');
									$scheduled = date('d M Y, h:i A', strtotime($appt['scheduled_at']));
									$location = ''; // you can populate location if stored
									$email = ''; // patient email not selected; extend query if needed
									$phone = '';
									?>
									<div class="appointment-list">
										<div class="profile-info-widget">
											<a href="patient-profile.php?id=<?= (int) $appt['patient_id'] ?>"
												class="booking-doc-img">
												<img src="<?= $patientImage ?>" alt="User Image">
											</a>
											<div class="profile-det-info">
												<h3><a
														href="patient-profile.php?id=<?= (int) $appt['patient_id'] ?>"><?= $patientName ?></a>
												</h3>
												<div class="patient-details">
													<h5><i class="far fa-clock"></i> <?= $scheduled ?></h5>
													<h5><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($location) ?>
													</h5>
													<h5><i class="fas fa-envelope"></i>
														<?= htmlspecialchars($appt['patient_email'] ?? $email) ?></h5>
													<h5 class="mb-0"><i class="fas fa-phone"></i>
														<?= htmlspecialchars($appt['patient_phone'] ?? $phone) ?></h5>
												</div>
											</div>
										</div>
										<div class="appointment-action p-2">
											<a href="#" class="btn btn-sm bg-info-light appt-view" data-toggle="modal"
												data-target="#appt_details" data-id="<?= (int) $appt['id'] ?>"
												data-status="<?= htmlspecialchars($appt['status'] ?? 'pending') ?>"
												data-scheduled="<?= htmlspecialchars($appt['scheduled_at'] ?? '') ?>"
												data-booked="<?= htmlspecialchars($appt['created_at'] ?? ($appt['booking_date'] ?? '')) ?>"
												data-status-updated="<?= htmlspecialchars($appt['status_updated_at'] ?? '') ?>"
												data-appt-code="<?= htmlspecialchars(sprintf('#APT%04d', (int) $appt['id'])) ?>">
												<i class="far fa-eye"></i> View
											</a>
											<button type="button" class="btn btn-sm bg-success-light appt-action"
												data-action="accept" data-id="<?= (int) $appt['id'] ?>">
												<i class="fas fa-check"></i> Accept
											</button>
											<button type="button" class="btn btn-sm bg-danger-light appt-action"
												data-action="cancel" data-id="<?= (int) $appt['id'] ?>">
												<i class="fas fa-times"></i> Cancel
											</button>
										</div>
									</div>
									<!-- /Appointment List -->
									<?php
								endforeach;
							else:
								?>
								<div class="appointment-list">
									<p>No appointments found.</p>
								</div>
							<?php endif; ?>

						</div>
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

	<!-- Appointment Details Modal -->
	<div class="modal fade custom-modal" id="appt_details">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">Appointment Details</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<ul class="info-details">
						<li>
							<div class="details-header">
								<div class="row">
									<div class="col-md-6">
										<span class="title" id="modal_appt_code">&nbsp;</span>
										<span class="text" id="modal_scheduled">&nbsp;</span>
									</div>
									<div class="col-md-6">
										<div class="text-right">
											<button type="button" class="btn bg-info-light btn-sm"
												id="topup_status">&nbsp;</button>
										</div>
									</div>
								</div>
							</div>
						</li>
						<li>
							<span class="title">Status:</span>
							<span class="text" id="modal_status">&nbsp;</span>
						</li>
						<li>
							<span class="title">Booking Date:</span>
							<span class="text" id="modal_booked">&nbsp;</span>
						</li>
						<li>
							<span class="title">Status Updated:</span>
							<span class="text" id="modal_status_updated">&nbsp;</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<!-- /Appointment Details Modal -->

	<!-- jQuery -->
	<script src="assets/js/jquery.min.js"></script>

	<!-- Bootstrap Core JS -->
	<script src="assets/js/popper.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>

	<!-- Sticky Sidebar JS -->
	<script src="assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
	<script src="assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>

	<!-- Custom JS -->
	<script src="assets/js/script.js"></script>

	<script>
		// Attach handlers to accept/cancel buttons
		(function () {
			function postAction(id, action) {
				return fetch('appointments_action.php', {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: new URLSearchParams({ appointment_id: id, action: action })
				}).then(r => r.json());
			}

			document.addEventListener('click', function (e) {
				var btn = e.target.closest('.appt-action');
				if (!btn) return;
				e.preventDefault();
				var id = btn.getAttribute('data-id');
				var action = btn.getAttribute('data-action');
				btn.disabled = true;
				postAction(id, action).then(function (res) {
					if (res && res.success) {
						// simple UI feedback: change button area to show status
						var container = btn.closest('.appointment-action');
						if (container) {
							container.innerHTML = '<span class="badge badge-success">' + (res.status || action) + '</span>';
						}
					} else {
						alert('Action failed: ' + (res && res.error ? res.error : 'Unknown'));
						btn.disabled = false;
					}
				}).catch(function (err) {
					alert('Request error');
					btn.disabled = false;
				});
			});

			// Populate appointment details modal when opened
			$(document).ready(function () {
				$('#appt_details').on('show.bs.modal', function (event) {
					var button = $(event.relatedTarget); // Button that triggered the modal
					var status = (button.data('status') || '').toString();
					var scheduled = button.data('scheduled') || '';
					var booked = button.data('booked') || '';
					var statusUpdated = button.data('status-updated') || '';
					var code = button.data('appt-code') || '';
					var modal = $(this);

					function parseAndFormat(dt) {
						if (!dt) return '';
						try {
							// Accept 'YYYY-MM-DD HH:MM:SS' or ISO
							var s = dt.toString().replace(' ', 'T');
							var d = new Date(s);
							if (isNaN(d.getTime())) return dt;
							return d.toLocaleString();
						} catch (e) { return dt; }
					}

					modal.find('#modal_appt_code').text(code || '');
					modal.find('#modal_scheduled').text(parseAndFormat(scheduled) || '');
					modal.find('#modal_status').text(status ? status.charAt(0).toUpperCase() + status.slice(1) : '');
					modal.find('#modal_booked').text(parseAndFormat(booked) || '');
					modal.find('#modal_status_updated').text(parseAndFormat(statusUpdated) || 'N/A');

					var statusBtn = modal.find('#topup_status');
					statusBtn.text(status ? status.charAt(0).toUpperCase() + status.slice(1) : '');
					// style the status button
					statusBtn.removeClass('bg-success-light bg-danger-light bg-info-light');
					if (status.toLowerCase() === 'completed') {
						statusBtn.addClass('bg-success-light');
					} else if (status.toLowerCase() === 'cancelled' || status.toLowerCase() === 'canceled') {
						statusBtn.addClass('bg-danger-light');
					} else {
						statusBtn.addClass('bg-info-light');
					}
				});
			});

		})();
	</script>

</body>

<!-- doccure/appointments.html  30 Nov 2019 04:12:09 GMT -->

</html>