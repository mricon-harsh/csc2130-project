// js/booking.js
// Used on booking.php: works out the total rent and stops past dates.

var bookingForm = document.getElementById("booking-form");

if (bookingForm) {
    var price = Number(bookingForm.getAttribute("data-price"));   // monthly rent from PHP
    var monthsSelect = document.getElementById("months");
    var totalAmount = document.getElementById("total-amount");
    var dateInput = document.getElementById("move_in_date");

    // Show the total, e.g. "KES 15,000"
    function updateTotal() {
        var total = price * Number(monthsSelect.value);
        totalAmount.textContent = "KES " + total.toLocaleString();
    }

    // Recalculate whenever the number of months changes
    monthsSelect.addEventListener("change", updateTotal);

    // Do not allow dates before today
    var today = new Date().toISOString().split("T")[0];
    dateInput.setAttribute("min", today);
    dateInput.value = today;

    updateTotal();
}
