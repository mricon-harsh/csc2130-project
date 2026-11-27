// This file is shared by all pages.
// It holds the room data and the functions that save/load bookings.

// ---------- ROOM DATA (our temporary "database") ----------
// IMAGE: each room has a photo inside assets/images
const rooms = [
  { id: 1, name: "Single Room", price: 3000, guests: 1, image: "assets/images/room1.jpg" },
  { id: 2, name: "Double Room", price: 5000, guests: 2, image: "assets/images/room2.jpg" },
  { id: 3, name: "Family Suite", price: 9000, guests: 4, image: "assets/images/room3.jpg" }
];

// Find one room using its id
function getRoomById(id) {
  for (let i = 0; i < rooms.length; i++) {
    if (rooms[i].id == id) {
      return rooms[i];
    }
  }
  return null;
}

// ---------- SAVE AND LOAD BOOKINGS (localStorage) ----------
function getBookings() {
  const saved = localStorage.getItem("bookings");

  if (saved === null) {
    return [];
  }
  return JSON.parse(saved);
}

function saveBookings(bookings) {
  localStorage.setItem("bookings", JSON.stringify(bookings));
}

// Check if a room is already booked on those dates
function isRoomTaken(roomId, checkIn, checkOut) {
  const bookings = getBookings();

  for (let i = 0; i < bookings.length; i++) {
    const b = bookings[i];

    if (b.roomId == roomId && checkIn < b.checkOut && checkOut > b.checkIn) {
      return true;
    }
  }
  return false;
}