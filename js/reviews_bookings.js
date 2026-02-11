function submitReview(serviceId) 
{
    const reviewText = document.getElementById(`review-${serviceId}`).value;
    if (reviewText) {
        // Assume an AJAX call to submit the review
        console.log(`Submitting review for service ID: ${serviceId}`);
        // Add AJAX code here to send review to the server
    } else {
        showNotification("Please enter a review before submitting.");
    }
}