    </main>
<style>
/* Footer Styles */
*{
       font-family: 'Times New Roman';
    } 
.main-footer {
    background-color: #1a202c;
    color: #ffffff;
    padding: 4rem 0 0;
    position: relative;
}

.footer-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 3rem;
    margin-bottom: 3rem;
}

.footer-section h3 {
    color: #ffffff;
    margin-bottom: 1.5rem;
    font-size: 1.2rem;
    font-weight: 600;
}

.footer-logo img {
    width: 95%;
    margin-bottom: -30px;
    margin-top: -70px;
    margin-left: -20;
}

.company-description {
    color: #a0aec0;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 35px;
    height: 35px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: #4299e1;
    transform: translateY(-3px);
}

.footer-links {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 0.8rem;
}

.footer-links a {
    color: #a0aec0;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: #ffffff;
}

.newsletter-form .form-group {
    position: relative;
    margin-bottom: 1rem;
}

.newsletter-form input {
    width: 100%;
    padding: 0.8rem;
    padding-right: 3rem;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 4px;
    color: #ffffff;
}

.newsletter-form button {
    position: absolute;
    right: 0;
    top: 0;
    height: 100%;
    width: 3rem;
    background: transparent;
    border: none;
    color: #ffffff;
    cursor: pointer;
    transition: color 0.3s ease;
}

.newsletter-form button:hover {
    color: #4299e1;
}

.contact-info p {
    color: #a0aec0;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding: 1.5rem 0;
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.footer-bottom p {
    color: #a0aec0;
}

.footer-bottom-links {
    display: flex;
    gap: 1.5rem;
}

.footer-bottom-links a {
    color: #a0aec0;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-bottom-links a:hover {
    color: #ffffff;
}

/* Cookie Consent */
.cookie-consent {
    display: none;
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: #2d3748;
    padding: 1rem 2rem;
    align-items: center;
    justify-content: space-between;
    z-index: 1000;
}

.cookie-consent p {
    color: #ffffff;
    margin: 0;
}

.cookie-buttons {
    display: flex;
    gap: 1rem;
}

.cookie-buttons button {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-accept {
    background: #4299e1;
    color: #ffffff;
}

.btn-learn {
    background: transparent;
    border: 1px solid #ffffff;
    color: #ffffff;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
    }

    .footer-bottom-links {
        justify-content: center;
    }

    .cookie-consent {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
}
</style>
    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-grid">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="http://localhost/booking-system/assets/images/logo.svg" alt="Company Logo">
                        
                    </div>
                    <p class="company-description">
                        Your trusted partner for all your travel and booking needs. Experience seamless service and exceptional support.
                    </p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/" target="_blank" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/?lang=en-in&mx=2" target="_blank" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/" target="_blank" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="https://in.linkedin.com/" target="_blank" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="faq.php">FAQs</a></li>
                    </ul>
                </div>

                <!-- Our Services -->
                <div class="footer-section">
                    <h3>Our Services</h3>
                    <ul class="footer-links">
                        <li><a href="http://localhost/booking-system2/search.php?type=flight">Flight Booking</a></li>
                        <li><a href="http://localhost/booking-system2/search.php?type=hotel">Hotel Booking</a></li>
                        <li><a href="http://localhost/booking-system2/search.php?type=car">Car Rental</a></li>
                        <li><a href="http://localhost/booking-system2/travel-insurance.php">Travel Insurance</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="footer-section">
                    <h3>News letter</h3>
                    <p>Subscribe to our news letter for the latest updates and offers.</p>
                    <form class="newsletter-form" id="newsletterForm">
                        <div class="form-group">
                            <input type="email" placeholder="Enter your email" required>
                            <button type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                    <div class="contact-info">
                        <p><i class="fas fa-phone"></i> +91 9898952006</p>
                        <p><i class="fas fa-envelope"></i> bookany06@gmail.com</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; <?php echo date('Y'); ?> BookAny. All rights reserved.</p>
                    <div class="footer-bottom-links">
                        <a href="privacy-policy.html">Privacy Policy</a>
                        <a href="terms.php">Terms & Conditions</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cookie Consent -->
        <div class="cookie-consent" id="cookieConsent">
            <p>We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.</p>
            <div class="cookie-buttons">
                <button id="acceptCookies" class="btn-accept">Accept</button>
                <button id="learnMore" class="btn-learn">Learn More</button>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="assets/js/main.js"></script>
    <?php if (isset($page_specific_js)): ?>
        <script src="assets/js/<?php echo $page_specific_js; ?>"></script>
    <?php endif; ?>

    <!-- Footer Scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Newsletter Form Submission
        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                try {
                    const email = this.querySelector('input[type="email"]').value;
                    const response = await fetch('process_newsletter.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ email })
                    });
                    
                    const result = await response.json();
                    if (result.success) {
                        alert('Thank you for subscribing!');
                        this.reset();
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Failed to subscribe. Please try again.');
                }
            });
        }

        // Cookie Consent
        const cookieConsent = document.getElementById('cookieConsent');
        const acceptCookies = document.getElementById('acceptCookies');
        
        if (cookieConsent && acceptCookies) {
            if (!localStorage.getItem('cookieConsent')) {
                cookieConsent.style.display = 'flex';
            }

            acceptCookies.addEventListener('click', function() {
                localStorage.setItem('cookieConsent', 'true');
                cookieConsent.style.display = 'none';
            });
        }
    });
    </script>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>