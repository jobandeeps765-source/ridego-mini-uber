<?php

session_start();

// Step 1: Check if user is logged in (session guard)
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user data
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fare calculation rates
$ride_types = [
    'economy' => ['rate_per_km' => 12, 'base_fare' => 30, 'name' => 'Economy', 'icon' => 'economy'],
    'comfort' => ['rate_per_km' => 18, 'base_fare' => 50, 'name' => 'Comfort', 'icon' => 'comfort'],
    'xl' => ['rate_per_km' => 25, 'base_fare' => 80, 'name' => 'XL', 'icon' => 'xl']
];

// Get first letter of user name for avatar
$avatar_letter = strtoupper(substr($user_name, 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Ride - RideGo</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="dashboard.php" class="sidebar-brand">
                    <div class="sidebar-brand-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </div>
                    RideGo
                </a>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="sidebar-link">
                    <span class="sidebar-link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"/>
                            <rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/>
                        </svg>
                    </span>
                    <span class="sidebar-link-text">Dashboard</span>
                </a>
                <a href="book_ride.php" class="sidebar-link active">
                    <span class="sidebar-link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </span>
                    <span class="sidebar-link-text">Book a Ride</span>
                </a>
                <a href="ride_history.php" class="sidebar-link">
                    <span class="sidebar-link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12,6 12,12 16,14"/>
                        </svg>
                    </span>
                    <span class="sidebar-link-text">Ride History</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar"><?php echo htmlspecialchars($avatar_letter); ?></div>
                    <div>
                        <div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
                        <div class="user-role"><?php echo htmlspecialchars(ucfirst($_SESSION['user_role'])); ?></div>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-outline btn-block" style="color: white; border-color: rgba(255,255,255,0.3);">
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1 class="page-title">Book a Ride</h1>
                <p class="page-subtitle">Enter your trip details to see the fare</p>
            </div>

            <div class="card">
                <!-- Booking Form -->
                <form id="bookingForm" class="booking-form">
                    <!-- Pickup Location -->
                    <div class="form-group">
                        <label for="pickup_location" class="form-label">Pickup Location</label>
                        <div class="input-with-icon">
                            <span class="input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="10" r="3"/>
                                    <path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/>
                                </svg>
                            </span>
                            <input type="text" id="pickup_location" name="pickup_location" class="form-input" 
                                   placeholder="Enter pickup address" required>
                        </div>
                        <p class="form-error" id="pickup_error"></p>
                    </div>

                    <!-- Dropoff Location -->
                    <div class="form-group">
                        <label for="dropoff_location" class="form-label">Drop-off Location</label>
                        <div class="input-with-icon">
                            <span class="input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </span>
                            <input type="text" id="dropoff_location" name="dropoff_location" class="form-input" 
                                   placeholder="Enter destination address" required>
                        </div>
                        <p class="form-error" id="dropoff_error"></p>
                    </div>

                    <!-- Distance -->
                    <div class="form-group">
                        <label for="distance" class="form-label">Distance (in km)</label>
                        <input type="number" id="distance" name="distance" class="form-input" 
                               placeholder="Enter distance in kilometers" step="0.01" min="0.1" required>
                        <p class="form-error" id="distance_error"></p>
                    </div>

                    <!-- Ride Type Selection -->
                    <div class="form-group">
                        <label class="form-label">Select Ride Type</label>
                        <div class="ride-types">
                            <!-- Economy -->
                            <div class="ride-type-card selected" data-type="economy" data-rate="12" data-base="30">
                                <div class="ride-type-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="1" y="3" width="15" height="13"/>
                                        <polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/>
                                        <circle cx="5.5" cy="18.5" r="2.5"/>
                                        <circle cx="18.5" cy="18.5" r="2.5"/>
                                    </svg>
                                </div>
                                <div class="ride-type-name">Economy</div>
                                <div class="ride-type-price">&#8377;12/km + &#8377;30 base</div>
                            </div>

                            <!-- Comfort -->
                            <div class="ride-type-card" data-type="comfort" data-rate="18" data-base="50">
                                <div class="ride-type-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="1" y="3" width="15" height="13"/>
                                        <polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/>
                                        <circle cx="5.5" cy="18.5" r="2.5"/>
                                        <circle cx="18.5" cy="18.5" r="2.5"/>
                                    </svg>
                                </div>
                                <div class="ride-type-name">Comfort</div>
                                <div class="ride-type-price">&#8377;18/km + &#8377;50 base</div>
                            </div>

                            <!-- XL -->
                            <div class="ride-type-card" data-type="xl" data-rate="25" data-base="80">
                                <div class="ride-type-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="1" y="3" width="22" height="14"/>
                                        <circle cx="6" cy="18" r="2"/>
                                        <circle cx="18" cy="18" r="2"/>
                                    </svg>
                                </div>
                                <div class="ride-type-name">XL</div>
                                <div class="ride-type-price">&#8377;25/km + &#8377;80 base</div>
                            </div>
                        </div>
                        <input type="hidden" id="ride_type" name="ride_type" value="economy">
                        <input type="hidden" id="rate_per_km" name="rate_per_km" value="12">
                        <input type="hidden" id="base_fare" name="base_fare" value="30">
                    </div>

                    <!-- Promo Code -->
                    <div class="form-group">
                        <label for="promo_code" class="form-label">Promo Code (optional)</label>
                        <input type="text" id="promo_code" name="promo_code" class="form-input" placeholder="Try RIDEGO10 or GREEN20">
                        <p class="form-hint" id="promoHint">RIDEGO10: 10% off any ride. GREEN20: 20% off Economy rides.</p>
                    </div>

                    <!-- Fare Preview -->
                    <div class="fare-preview" id="farePreview">
                        <div class="fare-preview-title">Estimated Fare</div>
                        <div class="fare-amount" id="fareAmount">&#8377;0.00</div>
                        <div class="fare-breakdown">
                            <span id="fareBreakdown">Base fare: &#8377;30 + Distance: 0 km</span>
                        </div>
                        <div class="fare-breakdown" id="discountLine" style="display:none;color:#16a34a;font-weight:600;margin-top:6px;"></div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary btn-block btn-lg" id="confirmBtn">
                        <span id="btnText">Confirm Booking</span>
                        <span class="spinner" id="btnSpinner" style="display: none;"></span>
                    </button>
                </form>

                <!-- Success Card (Hidden by default) -->
                <div class="success-card" id="successCard">
                    <div class="success-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22,4 12,14.01 9,11.01"/>
                        </svg>
                    </div>
                    <h3 class="success-title">Booking Confirmed!</h3>
                    <p class="success-message">Your ride has been booked successfully.</p>
                    
                    <div class="booking-details" id="bookingDetails">
                        <div class="booking-detail-row">
                            <span>Booking ID</span>
                            <span id="bookingId">#12345</span>
                        </div>
                        <div class="booking-detail-row">
                            <span>Pickup</span>
                            <span id="detailPickup">Central Station</span>
                        </div>
                        <div class="booking-detail-row">
                            <span>Drop-off</span>
                            <span id="detailDropoff">Airport</span>
                        </div>
                        <div class="booking-detail-row">
                            <span>Total Fare</span>
                            <span id="detailFare">&#8377;216.00</span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: center;">
                        <a href="ride_history.php" class="btn btn-outline">View Rides</a>
                        <button onclick="resetForm()" class="btn btn-primary">Book Another</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- JavaScript for AJAX Booking -->
    <script>
        // Fare calculation variables
        let selectedType = 'economy';
        let ratePerKm = 12;
        let baseFare = 30;

        // Ride type selection
        document.querySelectorAll('.ride-type-card').forEach(card => {
            card.addEventListener('click', function() {
                // Remove selected class from all cards
                document.querySelectorAll('.ride-type-card').forEach(c => c.classList.remove('selected'));
                
                // Add selected class to clicked card
                this.classList.add('selected');
                
                // Update selected type
                selectedType = this.dataset.type;
                ratePerKm = parseFloat(this.dataset.rate);
                baseFare = parseFloat(this.dataset.base);
                
                // Update hidden inputs
                document.getElementById('ride_type').value = selectedType;
                document.getElementById('rate_per_km').value = ratePerKm;
                document.getElementById('base_fare').value = baseFare;
                
                // Recalculate fare
                calculateFare();
            });
        });

        // Calculate fare when distance changes
        document.getElementById('distance').addEventListener('input', calculateFare);

        // Calculate fare function
        function calculateFare() {
            const distance = parseFloat(document.getElementById('distance').value) || 0;
            const promo = (document.getElementById('promo_code').value || '').trim().toUpperCase();
            let fare = (distance * ratePerKm) + baseFare;
            let discount = 0;
            let promoMsg = '';
            if (promo === 'RIDEGO10') { discount = fare * 0.10; promoMsg = 'Promo RIDEGO10 applied (-10%)'; }
            else if (promo === 'GREEN20' && selectedType === 'economy') { discount = fare * 0.20; promoMsg = 'Promo GREEN20 applied (-20% Economy)'; }
            else if (promo) { promoMsg = 'Invalid promo for selected ride'; }
            const finalFare = Math.max(fare - discount, 0);
            document.getElementById('fareAmount').innerHTML = '&#8377;' + finalFare.toFixed(2);
            document.getElementById('fareBreakdown').innerHTML = 'Base fare: &#8377;' + baseFare + ' + Distance: ' + distance + ' km';
            const dl = document.getElementById('discountLine');
            if (discount > 0) { dl.style.display='block'; dl.style.color='#16a34a'; dl.textContent = promoMsg + ' (You save ?' + discount.toFixed(2) + ')'; }
            else if (promoMsg) { dl.style.display='block'; dl.style.color='#dc2626'; dl.textContent = promoMsg; }
            else { dl.style.display='none'; dl.textContent=''; }
            return { finalFare, discount, promo: (discount>0?promo:'') };
        }
        document.getElementById('promo_code').addEventListener('input', calculateFare);

        // Form submission with AJAX
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form values
            const pickup = document.getElementById('pickup_location').value.trim();
            const dropoff = document.getElementById('dropoff_location').value.trim();
            const distance = parseFloat(document.getElementById('distance').value);
            const rideType = document.getElementById('ride_type').value;
            const promoCode = (document.getElementById('promo_code').value || '').trim().toUpperCase();
            const fareInfo = calculateFare();
            const fare = fareInfo.finalFare;

            // Clear previous errors
            document.querySelectorAll('.form-error').forEach(e => e.textContent = '');
            document.querySelectorAll('.form-input').forEach(i => i.classList.remove('error'));

            let hasError = false;

            // Validate pickup location
            if (!pickup) {
                document.getElementById('pickup_error').textContent = 'Pickup location is required';
                document.getElementById('pickup_location').classList.add('error');
                hasError = true;
            }

            // Validate dropoff location
            if (!dropoff) {
                document.getElementById('dropoff_error').textContent = 'Drop-off location is required';
                document.getElementById('dropoff_location').classList.add('error');
                hasError = true;
            }

            // Validate distance
            if (!distance || distance <= 0) {
                document.getElementById('distance_error').textContent = 'Please enter a valid distance';
                document.getElementById('distance').classList.add('error');
                hasError = true;
            }

            if (hasError) return;

            // Show loading state
            document.getElementById('btnText').style.display = 'none';
            document.getElementById('btnSpinner').style.display = 'inline-block';
            document.getElementById('confirmBtn').disabled = true;

            // Create XMLHttpRequest
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'process_booking.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    // Hide loading state
                    document.getElementById('btnText').style.display = 'inline-block';
                    document.getElementById('btnSpinner').style.display = 'none';
                    document.getElementById('confirmBtn').disabled = false;

                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);

                            if (response.success) {
                                // Show success card
                                const code = response.ride_code ? ' (' + response.ride_code + ')' : '';
                                document.getElementById('bookingId').textContent = '#' + response.booking_id + code;
                                document.getElementById('detailPickup').textContent = pickup;
                                document.getElementById('detailDropoff').textContent = dropoff;
                                let fareText = '&#8377;' + Number(response.fare).toFixed(2);
                                if (response.discount && response.discount > 0) { fareText += ' <span style="color:#16a34a;font-size:0.9em">(saved &#8377;' + Number(response.discount).toFixed(2) + ')</span>'; }
                                document.getElementById('detailFare').innerHTML = fareText;
                                
                                document.getElementById('bookingForm').style.display = 'none';
                                document.getElementById('successCard').classList.add('show');
                            } else {
                                alert(response.message || 'Booking failed. Please try again.');
                            }
                        } catch (e) {
                            alert('An error occurred. Please try again.');
                        }
                    } else {
                        alert('Server error. Please try again later.');
                    }
                }
            };

            // Prepare and send data
            const data = 'pickup_location=' + encodeURIComponent(pickup) +
                        '&dropoff_location=' + encodeURIComponent(dropoff) +
                        '&distance=' + encodeURIComponent(distance) +
                        '&ride_type=' + encodeURIComponent(rideType) +
                        '&fare=' + encodeURIComponent(fare) +
                        '&promo_code=' + encodeURIComponent(promoCode);

            xhr.send(data);
        });

        // Reset form to book another ride
        function resetForm() {
            document.getElementById('bookingForm').reset();
            document.getElementById('bookingForm').style.display = 'block';
            document.getElementById('successCard').classList.remove('show');
            
            // Reset ride type selection
            document.querySelectorAll('.ride-type-card').forEach(c => c.classList.remove('selected'));
            document.querySelector('.ride-type-card[data-type="economy"]').classList.add('selected');
            
            selectedType = 'economy';
            ratePerKm = 12;
            baseFare = 30;
            document.getElementById('ride_type').value = 'economy';
            
            calculateFare();
        }
    </script>
</body>
</html>
