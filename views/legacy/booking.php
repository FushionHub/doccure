<?php include 'includes/header.php'; ?>
<?php
// Load queries and optionally doctor info
require_once __DIR__ . '/includes/queries.php';
$doctor = null;
try {
	$pdo = getPDO();
	if (isset($_GET['doctor_id']) && is_numeric($_GET['doctor_id'])) {
		$doctor = getDoctorById($pdo, (int) $_GET['doctor_id']);
	}
} catch (Exception $e) {
	$doctor = null;
}
// helper to display fallback
function esc($v)
{
	return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
?>

<body>

	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<?php include 'includes/nav.php'; ?>
		<!-- /Header -->

		<!-- Breadcrumb -->
		<div class="breadcrumb-bar">
			<div class="container-fluid">
				<div class="row align-items-center">
					<div class="col-md-12 col-12">
						<nav aria-label="breadcrumb" class="page-breadcrumb">
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">Booking</li>
							</ol>
						</nav>
						<h2 class="breadcrumb-title">Booking</h2>
					</div>
				</div>
			</div>
		</div>
		<!-- /Breadcrumb -->

		<!-- Page Content -->
		<div class="content">
			<div class="container">

				<div class="row">
					<div class="col-12">

						<div class="card">
							<div class="card-body">
								<div class="booking-doc-info">
									<a href="doctor-profile.php<?= $doctor ? '?id=' . (int) $doctor['id'] : '' ?>"
										class="booking-doc-img">
										<img src="<?= esc($doctor['profile_image'] ?? 'assets/img/doctors/doctor-thumb-02.jpg') ?>"
											alt="User Image">
									</a>
									<div class="booking-info">
										<h4><a
												href="doctor-profile.php<?= $doctor ? '?id=' . (int) $doctor['id'] : '' ?>"><?php if ($doctor) {
															 echo 'Dr. ' . esc($doctor['name']);
														 } else {
															 echo 'Dr. Name';
														 } ?></a>
										</h4>
										<div class="rating">
											<?php
											$avg = $doctor['rating_avg'] ?? 0;
											$cnt = $doctor['rating_count'] ?? 0;
											$full = (int) floor($avg);
											for ($i = 0; $i < 5; $i++) {
												echo '<i class="fas fa-star' . ($i < $full ? ' filled' : '') . '"></i>';
											}
											?>
											<span class="d-inline-block average-rating"><?= esc($cnt) ?></span>
										</div>
										<p class="text-muted mb-0"><i class="fas fa-map-marker-alt"></i>
											<?= esc($doctor['city'] ?? 'Location') ?></p>
										<p class="text-muted mb-0">
											<small><?= esc($doctor['specialties'] ?? '') ?></small>
										</p>
									</div>
								</div>
							</div>
						</div>

						<!-- Schedule Widget -->
						<div class="card booking-schedule schedule-widget">

							<!-- Schedule Header -->
							<div class="schedule-header">
								<div class="row">
									<div class="col-md-12">

										<!-- Week Navigation -->
										<div class="week-navigation"
											style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 10px 0;">
											<button id="prev-week-btn" class="btn btn-sm btn-outline-primary"
												style="flex: 0;">
												<i class="fa fa-chevron-left"></i> Previous Week
											</button>
											<div id="week-info" style="text-align: center; flex: 1; font-weight: 500;">
												<!-- Week range will be inserted here -->
											</div>
											<button id="next-week-btn" class="btn btn-sm btn-outline-primary"
												style="flex: 0;">
												Next Week <i class="fa fa-chevron-right"></i>
											</button>
										</div>

										<!-- Day Slot -->
										<div class="day-slot">
											<ul id="day-slot-list">
												<!-- Dynamic day slots will be generated here -->
											</ul>
										</div>
										<!-- /Day Slot -->

									</div>
								</div>
							</div>
							<!-- /Schedule Header --> <!-- Schedule Content -->
							<div class="schedule-cont">
								<div class="row">
									<div class="col-md-12">

										<!-- Time Slot -->
										<div class="time-slot">
											<ul class="clearfix" id="time-slot-list">
												<!-- Dynamic time slots will be generated here -->
											</ul>
										</div>

										<!-- hidden input to store picked datetime -->
										<input type="hidden" id="selected_datetime" name="selected_datetime" value="">
										<!-- /Time Slot -->

									</div>
								</div>
							</div>
							<!-- /Schedule Content -->

						</div>
						<!-- /Schedule Widget -->

						<!-- Submit Section -->
						<!-- Booking Summary -->
						<div class="card booking-card mb-3">
							<div class="card-body">
								<div class="booking-summary">
									<div class="booking-item-wrap">
										<ul class="booking-date">
											<li>Date <span>Not selected</span></li>
											<li>Time <span>Not selected</span></li>
										</ul>
										<ul class="booking-fee">
											<li>Consulting Fee <span>$<?= esc($doctor['fees_min'] ?? '0.00') ?></span>
											</li>
										</ul>
										<div class="booking-total">
											<ul class="booking-total-list">
												<li>
													<span>Total</span>
													<span
														class="total-cost">$<?= esc($doctor['fees_min'] ?? '0.00') ?></span>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="submit-section proceed-btn text-right">
							<a href="checkout.php" class="btn btn-primary submit-btn">Proceed to Pay</a>
						</div>
						<!-- /Submit Section -->

					</div>
				</div>
			</div>

		</div>
		<!-- /Page Content -->

		<!-- Footer -->
		<?php include 'includes/footer.php'; ?>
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

	<!-- Dynamic Date Slot Generation -->
	<script>
		(function () {
			const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
			const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
			let currentWeekOffset = 0; // 0 = current week, -1 = previous week, 1 = next week, etc.
			let selectedDate = null;
			let selectedDateIndex = 4; // Default to Friday (index 4, Mon-Sun)

			// Business hours configuration
			const BUSINESS_HOURS = {
				startHour: 9,    // 9 AM
				endHour: 17,     // 5 PM
				slotDuration: 60 // Minutes per slot
			};

			// Generate time slot array based on business hours
			function generateTimeSlots() {
				const slots = [];
				for (let hour = BUSINESS_HOURS.startHour; hour < BUSINESS_HOURS.endHour; hour++) {
					slots.push({
						hour: hour,
						minute: 0,
						display: formatTime(hour, 0)
					});
				}
				return slots;
			}

			// Format time in 12-hour format
			function formatTime(hour, minute) {
				const period = hour >= 12 ? 'PM' : 'AM';
				const displayHour = hour > 12 ? hour - 12 : (hour === 0 ? 12 : hour);
				const displayMinute = minute.toString().padStart(2, '0');
				return `${displayHour}:${displayMinute} ${period}`;
			}

			// Check if time slot is available (not in the past)
			function isSlotAvailable(slotDate, hour, minute) {
				const now = new Date();
				const slotDateTime = new Date(slotDate);
				slotDateTime.setHours(hour, minute, 0, 0);
				return slotDateTime > now;
			}

			// Initialize the day slots
			function generateDaySlots() {
				const today = new Date();
				// Get the Monday of the current week (or adjusted by offset)
				const firstDay = getMonday(today);
				firstDay.setDate(firstDay.getDate() + (currentWeekOffset * 7));

				const daySlotList = document.getElementById('day-slot-list');
				daySlotList.innerHTML = ''; // Clear previous slots

				// Generate 7 days (Mon-Sun)
				for (let i = 0; i < 7; i++) {
					const date = new Date(firstDay);
					date.setDate(date.getDate() + i);
					const dayName = dayNames[date.getDay()];
					const dateNum = date.getDate();
					const monthName = monthNames[date.getMonth()];
					const year = date.getFullYear();
					const dateString = `${dateNum} ${monthName} ${year}`;

					const li = document.createElement('li');
					li.style.cursor = 'pointer';
					li.style.padding = '10px';
					li.style.borderRadius = '8px';
					li.style.transition = 'all 0.3s ease';
					li.innerHTML = `
						<span>${dayName}</span>
						<span class="slot-date">${dateNum} ${monthName} <small class="slot-year">${year}</small></span>
					`;
					li.dataset.date = dateString;
					li.dataset.dateIndex = i;

					// Highlight if this is the selected date
					if (selectedDate === dateString) {
						li.style.backgroundColor = '#007bff';
						li.style.color = 'white';
						li.classList.add('selected-date');
					}

					// Add hover effect
					li.addEventListener('mouseenter', function () {
						if (selectedDate !== dateString) {
							this.style.backgroundColor = '#f0f0f0';
						}
					});

					li.addEventListener('mouseleave', function () {
						if (selectedDate !== dateString) {
							this.style.backgroundColor = 'transparent';
						}
					});

					// Click handler for date selection
					li.addEventListener('click', function () {
						selectDate(this);
					});

					daySlotList.appendChild(li);
				}

				// Update week info display
				updateWeekInfo(firstDay);
			}

			// Generate dynamic time slots for the selected week
			function generateTimeSlotsList() {
				const timeSlotList = document.getElementById('time-slot-list');
				timeSlotList.innerHTML = ''; // Clear previous slots

				const timeSlots = generateTimeSlots();
				const today = new Date();
				const firstDay = getMonday(today);
				firstDay.setDate(firstDay.getDate() + (currentWeekOffset * 7));

				// For each day of the week
				for (let dayIndex = 0; dayIndex < 7; dayIndex++) {
					const li = document.createElement('li');
					const currentDate = new Date(firstDay);
					currentDate.setDate(currentDate.getDate() + dayIndex);

					// Generate time slots for this day
					timeSlots.forEach((slot, slotIndex) => {
						const a = document.createElement('a');
						a.className = 'timing';
						a.href = '#';

						// Check availability
						const available = isSlotAvailable(currentDate, slot.hour, slot.minute);
						if (!available) {
							a.style.opacity = '0.5';
							a.style.cursor = 'not-allowed';
							a.setAttribute('data-disabled', 'true');
						}

						const timeDisplay = slot.display.split(' ');
						a.innerHTML = `<span>${timeDisplay[0]}</span> <span>${timeDisplay[1]}</span>`;
						a.dataset.time = slot.display;

						li.appendChild(a);
					});

					timeSlotList.appendChild(li);
				}
			}

			// Handle date selection
			function selectDate(dateElement) {
				const dateText = dateElement.dataset.date;
				const dateIndex = parseInt(dateElement.dataset.dateIndex);

				// Remove previous selection styling
				document.querySelectorAll('#day-slot-list li').forEach(li => {
					li.style.backgroundColor = 'transparent';
					li.style.color = 'inherit';
					li.classList.remove('selected-date');
				});

				// Add selection styling to current
				dateElement.style.backgroundColor = '#007bff';
				dateElement.style.color = 'white';
				dateElement.classList.add('selected-date');

				// Update selected date
				selectedDate = dateText;
				selectedDateIndex = dateIndex;

				// Clear time slot selection
				document.querySelectorAll('.time-slot .timing').forEach(el => el.classList.remove('selected'));

				// Update the visible time slots to correspond to the selected date
				updateTimeSlotsForDate(dateIndex);

				// Update booking summary with just the date
				const dateSpan = document.querySelector('.booking-date li:first-child span');
				if (dateSpan) dateSpan.textContent = dateText;

				// Reset time if date changes
				const timeSpan = document.querySelector('.booking-date li:nth-child(2) span');
				if (timeSpan) timeSpan.textContent = 'Not selected';

				// Clear the hidden datetime input
				document.getElementById('selected_datetime').value = '';
			}

			// Update time slots layout for selected date (column i)
			function updateTimeSlotsForDate(dateIndex) {
				const timeSlotUl = document.querySelector('.time-slot ul');
				const timeLis = Array.from(timeSlotUl.children);

				// Add visual indicator to the time slot column
				timeLis.forEach((li, idx) => {
					if (idx === dateIndex) {
						li.style.opacity = '1';
						li.style.borderLeft = '3px solid #007bff';
						li.style.paddingLeft = '10px';
					} else {
						li.style.opacity = '0.5';
						li.style.borderLeft = 'none';
						li.style.paddingLeft = '0';
					}
				});
			}

			// Get Monday of the week for a given date
			function getMonday(date) {
				const d = new Date(date);
				const day = d.getDay();
				const diff = d.getDate() - day + (day === 0 ? -6 : 1); // Adjust when day is Sunday
				return new Date(d.setDate(diff));
			}

			// Update the week range display
			function updateWeekInfo(startDate) {
				const endDate = new Date(startDate);
				endDate.setDate(endDate.getDate() + 6);

				const formatDate = (d) => `${d.getDate()} ${monthNames[d.getMonth()]} ${d.getFullYear()}`;
				const weekInfo = document.getElementById('week-info');
				weekInfo.textContent = `${formatDate(startDate)} - ${formatDate(endDate)}`;

				// Disable previous button if trying to go before today's week
				const today = new Date();
				const todayMonday = getMonday(today);
				const prevBtn = document.getElementById('prev-week-btn');
				prevBtn.disabled = currentWeekOffset <= -Math.ceil((todayMonday.getTime() - new Date(1970, 0, 1).getTime()) / (7 * 24 * 60 * 60 * 1000));
				// More practical: disable if trying to go to past weeks
				prevBtn.disabled = startDate < new Date(today.getFullYear(), today.getMonth(), today.getDate());
			}

			// Event listeners for week navigation
			document.getElementById('prev-week-btn').addEventListener('click', function () {
				currentWeekOffset--;
				selectedDate = null; // Reset date selection on week change
				selectedDateIndex = 4;
				generateDaySlots();
				generateTimeSlotsList();
			});

			document.getElementById('next-week-btn').addEventListener('click', function () {
				currentWeekOffset++;
				selectedDate = null; // Reset date selection on week change
				selectedDateIndex = 4;
				generateDaySlots();
				generateTimeSlotsList();
			});

			// When a time slot is clicked, compute the date from the day-slot and update summary/right panel
			document.addEventListener('click', function (ev) {
				if (!ev.target.closest('.time-slot .timing')) return;
				ev.preventDefault();

				const a = ev.target.closest('.timing');

				// Check if slot is disabled
				if (a.getAttribute('data-disabled') === 'true') {
					alert('This time slot is not available');
					return;
				}

				// Check if a date has been selected
				if (!selectedDate) {
					alert('Please select a date first');
					return;
				}

				const timeText = a.dataset.time || (a.textContent || a.innerText || '');

				// Build a datetime string
				const scheduled = selectedDate + ' ' + timeText.replace(/\s+/g, ' ').trim();

				// set hidden input and update booking summary
				document.getElementById('selected_datetime').value = scheduled;

				// Remove previous selection
				document.querySelectorAll('.time-slot .timing').forEach(el => el.classList.remove('selected'));
				// Add selection to current
				a.classList.add('selected');

				// update right panel booking summary
				const timeSpan = document.querySelector('.booking-date li:nth-child(2) span');
				if (timeSpan) timeSpan.textContent = timeText;

				// update proceed link
				const proceed = document.querySelector('.submit-section.proceed-btn a');
				if (proceed) {
					const url = new URL(proceed.href, window.location.origin);
					url.searchParams.set('scheduled', scheduled);
					if (<?= $doctor ? (int) $doctor['id'] : 0 ?>) url.searchParams.set('doctor_id', <?= $doctor ? (int) $doctor['id'] : 0 ?>);
					proceed.href = url.toString();
				}
			});

			// Initialize on page load
			generateDaySlots();
			generateTimeSlotsList();
		})();
	</script>

</body>

<!-- doccure/booking.html  30 Nov 2019 04:12:16 GMT -->

</html>