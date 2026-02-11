function selectSeat(seatId) {
    const seat = document.getElementById(seatId);
    if (!seat.classList.contains('booked')) {
        seat.classList.toggle('selected');
    } else {
        showNotification("This seat is already booked.");
    }
}