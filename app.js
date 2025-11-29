document.addEventListener('DOMContentLoaded', () => {
	const btn = document.getElementById('check-availability');
	if (!btn) return;
	btn.addEventListener('click', async () => {
		const roomId = btn.dataset.room;
		const form = document.getElementById('booking-form');
		const checkIn = form.querySelector('input[name="check_in"]').value;
		const checkOut = form.querySelector('input[name="check_out"]').value;
		const statusEl = document.getElementById('availability-status');
		statusEl.textContent = 'Checking availability...';
		statusEl.style.color = '#94a3b8';
		if (!checkIn || !checkOut) {
			statusEl.textContent = 'Please select check-in and check-out dates.';
			statusEl.style.color = '#fca5a5';
			return;
		}
		try {
			// Build API URL relative to current page location
			const basePath = window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/'));
			const apiPath = basePath + '/api/check-availability.php';
			const url = new URL(apiPath, window.location.origin);
			url.searchParams.set('room_id', roomId);
			url.searchParams.set('check_in', checkIn);
			url.searchParams.set('check_out', checkOut);
			const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' }});
			const data = await res.json();
			if (data.ok && data.available) {
				statusEl.textContent = 'Great news! Your selected dates are available.';
				statusEl.style.color = '#22d3ee';
			} else if (data.ok && !data.available) {
				statusEl.textContent = 'Sorry, those dates are not available. Try different dates.';
				statusEl.style.color = '#fca5a5';
			} else {
				statusEl.textContent = 'Could not check availability. Please try again.';
				statusEl.style.color = '#fca5a5';
			}
		} catch (e) {
			statusEl.textContent = 'Network error. Please try again.';
			statusEl.style.color = '#fca5a5';
		}
	});
});



