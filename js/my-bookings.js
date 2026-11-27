// Shows and cancels bookings on my-bookings.html

const bookingsList = document.getElementById("bookings-list");

function showBookings() {
  const bookings = getBookings();
  bookingsList.innerHTML = "";

  if (bookings.length === 0) {
    bookingsList.innerHTML = "<p>No bookings yet.</p>";
    return;
  }

  for (let i = 0; i < bookings.length; i++) {
    const b = bookings[i];

    bookingsList.innerHTML += `
      <div class="booking-item">
        <p><strong>${b.name}</strong> (${b.phone})</p>
        <p>${b.roomName}: ${b.checkIn} to ${b.checkOut}</p>
        <p>Total: KES ${b.total}</p>
        <button class="btn btn-cancel" onclick="cancelBooking(${b.id})">Cancel Booking</button>
      </div>
    `;
  }
}

function cancelBooking(bookingId) {
  const bookings = getBookings();
  const remaining = [];

  for (let i = 0; i < bookings.length; i++) {
    if (bookings[i].id !== bookingId) {
      remaining.push(bookings[i]);
    }
  }

  saveBookings(remaining);
  showBookings();
}

showBookings();