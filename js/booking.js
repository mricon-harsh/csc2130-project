// Handles the booking form on booking.html

// ---------- 1. GET ELEMENTS (using their ids) ----------
const bookingForm = document.getElementById("booking-form");
const guestName = document.getElementById("guest-name");
const guestPhone = document.getElementById("guest-phone");
const roomSelect = document.getElementById("room-select");
const checkInInput = document.getElementById("check-in");
const checkOutInput = document.getElementById("check-out");
const totalPrice = document.getElementById("total-price");
const message = document.getElementById("message");

// ---------- 2. FILL THE ROOM DROPDOWN ----------
roomSelect.innerHTML = `<option value="">-- Select a room --</option>`;

for (let i = 0; i < rooms.length; i++) {
  const room = rooms[i];
  roomSelect.innerHTML += `<option value="${room.id}">${room.name} - KES ${room.price}</option>`;
}

// If the user clicked "Book this room" on the rooms page,
// the room id is in the address (booking.html?room=2). Select it.
const params = new URLSearchParams(window.location.search);
const chosenRoom = params.get("room");

if (chosenRoom !== null) {
  roomSelect.value = chosenRoom;
}

// ---------- 3. CALCULATE THE TOTAL ----------
function getNights() {
  if (checkInInput.value === "" || checkOutInput.value === "") {
    return 0;
  }

  const checkIn = new Date(checkInInput.value);
  const checkOut = new Date(checkOutInput.value);
  const oneDay = 1000 * 60 * 60 * 24;

  return (checkOut - checkIn) / oneDay;
}

function updateTotal() {
  const room = getRoomById(roomSelect.value);
  const nights = getNights();

  if (room !== null && nights > 0) {
    totalPrice.textContent = "Total: KES " + (room.price * nights) + " (" + nights + " night(s))";
  } else {
    totalPrice.textContent = "Total: KES 0";
  }
}

// Show the total again whenever the user changes the room or dates
roomSelect.addEventListener("change", updateTotal);
checkInInput.addEventListener("change", updateTotal);
checkOutInput.addEventListener("change", updateTotal);

// Show the total once when the page opens (in case a room was chosen)
updateTotal();

// ---------- 4. SHOW MESSAGES ----------
function showMessage(text, type) {
  message.textContent = text;
  message.className = type; // "success" or "error"
}

// ---------- 5. WHEN THE FORM IS SUBMITTED ----------
bookingForm.addEventListener("submit", function (event) {
  event.preventDefault(); // stop the page from reloading

  const room = getRoomById(roomSelect.value);
  const nights = getNights();
  const today = new Date().toISOString().split("T")[0];

  // Checks
  if (checkInInput.value < today) {
    showMessage("Check-in date cannot be in the past.", "error");
    return;
  }

  if (nights <= 0) {
    showMessage("Check-out must be after check-in.", "error");
    return;
  }

  if (isRoomTaken(room.id, checkInInput.value, checkOutInput.value)) {
    showMessage("Sorry, that room is already booked on those dates.", "error");
    return;
  }

  // Create the booking
  const booking = {
    id: Date.now(),
    name: guestName.value,
    phone: guestPhone.value,
    roomId: room.id,
    roomName: room.name,
    checkIn: checkInInput.value,
    checkOut: checkOutInput.value,
    total: room.price * nights
  };

  // Save it
  const bookings = getBookings();
  bookings.push(booking);
  saveBookings(bookings);

  showMessage("Booking confirmed! Total: KES " + booking.total + ". See it on the My Bookings page.", "success");
  bookingForm.reset();
  updateTotal();
});

// Do not allow past dates in the date picker
checkInInput.min = new Date().toISOString().split("T")[0];