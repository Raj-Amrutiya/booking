function loadTrainBooking() {
    // Show loading indicator
    document.getElementById('bookingContent').innerHTML = 'Loading...';
    
    // Make AJAX request
    fetch('train.php')
        .then(response => response.text())
        .then(data => {
            // Insert the content into the div
            document.getElementById('bookingContent').innerHTML = data;
            
            // Scroll to the content
            document.getElementById('bookingContent').scrollIntoView({ 
                behavior: 'smooth' 
            });
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('bookingContent').innerHTML = 'Error loading content. Please try again.';
        });
}

// Add this if you want to handle other booking types
function loadBookingContent(type) {
    const pages = {
        'train': 'train.php',
        'flight': 'flight.php',
        'hotel': 'hotel.php',
        // Add other booking types as needed
    };
    
    if (pages[type]) {
        document.getElementById('bookingContent').innerHTML = 'Loading...';
        
        fetch(pages[type])
            .then(response => response.text())
            .then(data => {
                document.getElementById('bookingContent').innerHTML = data;
                document.getElementById('bookingContent').scrollIntoView({ 
                    behavior: 'smooth' 
                });
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('bookingContent').innerHTML = 'Error loading content. Please try again.';
            });
    }
} 