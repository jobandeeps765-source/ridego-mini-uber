<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RideGo - Your Reliable Ride Partner</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <!-- Brand Logo -->
            <a href="index.php" class="navbar-brand">
                <div class="navbar-brand-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                    </svg>
                </div>
                RideGo
            </a>

            <!-- Navigation Links -->
            <div class="navbar-links">
                <a href="#features" class="navbar-link">Features</a>
                <a href="#how-it-works" class="navbar-link">How It Works</a>
            </div>

            <!-- Auth Buttons -->
            <div class="navbar-auth">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- User is logged in -->
                    <a href="/dashboard.php" class="btn btn-primary btn-sm">Go to Dashboard</a>
                <?php else: ?>
                    <!-- User is not logged in -->
                    <a href="/login.php" class="navbar-link">Login</a>
                    <a href="/register.php" class="btn btn-primary btn-sm">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <!-- Hero Content -->
            <div class="hero-content">
                <h1>Get Where You Need To Go, <span>Faster</span></h1>
                <p>Book your ride in seconds with RideGo. Reliable drivers, transparent pricing, and rides for every budget. Your city, your way.</p>
                <div style="margin-top:14px;display:inline-flex;gap:8px;align-items:center;background:#ecfdf5;color:#166534;padding:8px 12px;border-radius:999px;font-weight:600;font-size:0.9rem;">Promo: RIDEGO10 (10% off) ? GREEN20 (20% off Economy)</div>
                <div class="hero-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="/dashboard.php" class="btn btn-primary btn-lg">Book a Ride</a>
                    <?php else: ?>
                        <a href="/register.php" class="btn btn-primary btn-lg">Get Started Free</a>
                        <a href="/login.php" class="btn btn-outline btn-lg">Login</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Hero Illustration -->
            <div class="hero-image">
                <svg class="hero-illustration" viewBox="0 0 500 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Background Circle -->
                    <circle cx="250" cy="200" r="150" fill="#fff3e0"/>

                    <!-- Car Body -->
                    <path d="M150 220 L160 200 Q170 170 200 170 L300 170 Q330 170 340 200 L350 220" stroke="#1a1a2e" stroke-width="4" fill="#f5a623" stroke-linecap="round"/>

                    <!-- Car Roof -->
                    <path d="M180 170 L190 140 Q200 120 230 120 L270 120 Q300 120 310 140 L320 170" stroke="#1a1a2e" stroke-width="4" fill="none" stroke-linecap="round"/>

                    <!-- Windows -->
                    <path d="M195 165 L200 145 Q210 130 235 130 L265 130 Q290 130 300 145 L305 165" fill="#1a1a2e" opacity="0.8"/>

                    <!-- Wheels -->
                    <circle cx="190" cy="225" r="25" fill="#1a1a2e"/>
                    <circle cx="190" cy="225" r="15" fill="#6b7280"/>
                    <circle cx="190" cy="225" r="5" fill="#1a1a2e"/>

                    <circle cx="310" cy="225" r="25" fill="#1a1a2e"/>
                    <circle cx="310" cy="225" r="15" fill="#6b7280"/>
                    <circle cx="310" cy="225" r="5" fill="#1a1a2e"/>

                    <!-- Headlights -->
                    <circle cx="160" cy="210" r="8" fill="#fbbf24"/>
                    <circle cx="340" cy="210" r="8" fill="#fbbf24"/>

                    <!-- Location Pin -->
                    <path d="M250 100 C270 100 280 115 280 130 C280 150 250 170 250 170 C250 170 220 150 220 130 C220 115 230 100 250 100" fill="#ef4444"/>
                    <circle cx="250" cy="130" r="12" fill="white"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="features-container">
            <h2 class="section-title">Why Choose RideGo?</h2>
            <p class="section-subtitle">Everything you need for a comfortable, affordable ride</p>

            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12,6 12,12 16,14"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Fast Booking</h3>
                    <p class="feature-description">Book your ride in seconds with our intuitive interface. No complicated forms or long waiting times.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Transparent Pricing</h3>
                    <p class="feature-description">Know your fare before you ride. No hidden fees or surprises. Pay only for what you see.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Verified Drivers</h3>
                    <p class="feature-description">All our drivers are thoroughly vetted and rated by users like you. Travel with confidence.</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="1" y="3" width="15" height="13"/>
                            <polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/>
                            <circle cx="5.5" cy="18.5" r="2.5"/>
                            <circle cx="18.5" cy="18.5" r="2.5"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Multiple Ride Types</h3>
                    <p class="feature-description">Choose from Economy, Comfort, or XL based on your needs and budget. Travel your way.</p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">Real-time Tracking</h3>
                    <p class="feature-description">Track your driver's location in real-time. Know exactly when they'll arrive at your location.</p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22,4 12,14.01 9,11.01"/>
                        </svg>
                    </div>
                    <h3 class="feature-title">24/7 Support</h3>
                    <p class="feature-description">Need help? Our support team is available round the clock to assist you with any queries.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works" id="how-it-works">
        <div class="features-container">
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Get your ride in four simple steps</p>

            <div class="steps-grid">
                <!-- Step 1 -->
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Create Account</h3>
                    <p class="step-description">Sign up in minutes with your email and phone number. It's free and takes just 30 seconds.</p>
                </div>

                <!-- Step 2 -->
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Enter Locations</h3>
                    <p class="step-description">Enter your pickup and dropoff locations. We support addresses across the city.</p>
                </div>

                <!-- Step 3 -->
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3 class="step-title">Choose Your Ride</h3>
                    <p class="step-description">Select from Economy, Comfort, or XL based on your needs. See the fare upfront.</p>
                </div>

                <!-- Step 4 -->
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Confirm & Go</h3>
                    <p class="step-description">Confirm your booking and get matched with a nearby driver. Track your ride in real-time.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <!-- Brand Column -->
            <div>
                <div class="footer-brand">
                    <div class="footer-brand-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </div>
                    RideGo
                </div>
                <p class="footer-description">Your reliable ride partner. Book affordable rides anytime, anywhere in the city.</p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer-title">Quick Links</h4>
                <div class="footer-links">
                    <a href="index.php" class="footer-link">Home</a>
                    <a href="#features" class="footer-link">Features</a>
                    <a href="#how-it-works" class="footer-link">How It Works</a>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="/register.php" class="footer-link">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Support -->
            <div>
                <h4 class="footer-title">Support</h4>
                <div class="footer-links">
                    <a href="#" class="footer-link">Help Center</a>
                    <a href="#" class="footer-link">Contact Us</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 RideGo. All rights reserved. Built for learning purposes.</p>
        </div>
    </footer>

    <!-- Smooth Scroll Script -->
    <script>
        
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
