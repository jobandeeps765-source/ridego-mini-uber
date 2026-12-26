/**
 * RideGo - Modern Frontend Application
 * Built with Vanilla JavaScript, HTML5, CSS3
 */

// ============ Configuration ============
const CONFIG = {
    API_BASE: 'http://localhost:8000',
    SESSION_KEY: 'ridego_user'
};

// ============ State Management ============
const State = {
    user: null,
    isLoggedIn: false,
    
    setUser(user) {
        this.user = user;
        this.isLoggedIn = !!user;
        if (user) {
            localStorage.setItem(CONFIG.SESSION_KEY, JSON.stringify(user));
        } else {
            localStorage.removeItem(CONFIG.SESSION_KEY);
        }
        this.notify();
    },
    
    getUser() {
        if (!this.user) {
            const stored = localStorage.getItem(CONFIG.SESSION_KEY);
            if (stored) {
                this.user = JSON.parse(stored);
                this.isLoggedIn = true;
            }
        }
        return this.user;
    },
    
    logout() {
        this.setUser(null);
        window.location.href = 'login.html';
    },
    
    listeners: [],
    notify() {
        this.listeners.forEach(fn => fn(this.user));
    },
    
    subscribe(fn) {
        this.listeners.push(fn);
    }
};

// ============ API Service ============
const API = {
    async request(endpoint, options = {}) {
        const url = `${CONFIG.API_BASE}/${endpoint}`;
        const defaults = {
            headers: {
                'Content-Type': 'application/json',
            },
            credentials: 'include'
        };
        
        try {
            const response = await fetch(url, { ...defaults, ...options });
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.error || 'Request failed');
            }
            
            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    },
    
    async login(email, password) {
        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);
        
        const response = await fetch(`${CONFIG.API_BASE}/login.php`, {
            method: 'POST',
            body: formData,
            credentials: 'include'
        });
        
        // Check if redirected (successful login)
        if (response.redirected) {
            // Fetch user data after redirect
            const userData = this.parseSessionFromResponse(response);
            return userData;
        }
        
        // Parse error message
        const html = await response.text();
        if (html.includes('Invalid email or password')) {
            throw new Error('Invalid email or password');
        }
        throw new Error('Login failed');
    },
    
    parseSessionFromResponse(response) {
        // For now, return email from form
        return { loggedIn: true };
    },
    
    async register(data) {
        const formData = new FormData();
        Object.keys(data).forEach(key => formData.append(key, data[key]));
        
        const response = await fetch(`${CONFIG.API_BASE}/register.php`, {
            method: 'POST',
            body: formData,
            credentials: 'include'
        });
        
        if (response.redirected) {
            return { success: true };
        }
        
        const html = await response.text();
        if (html.includes('already registered')) {
            throw new Error('Email already registered');
        }
        
        return { success: true };
    },
    
    async bookRide(rideData) {
        return this.request('process_booking.php', {
            method: 'POST',
            body: JSON.stringify(rideData)
        });
    },
    
    async getRideHistory() {
        return this.request('ride_history.php');
    }
};

// ============ Components ============
const Components = {
    // Navbar Component
    navbar() {
        const user = State.getUser();
        return `
            <nav class="navbar">
                <div class="navbar-container">
                    <a href="#" class="navbar-brand" onclick="App.navigate('home')">
                        <div class="navbar-brand-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                            </svg>
                        </div>
                        RideGo
                    </a>
                    
                    <div class="navbar-links">
                        <a href="#" class="navbar-link" onclick="App.navigate('home')">Home</a>
                        ${user ? `<a href="#" class="navbar-link" onclick="App.navigate('dashboard')">Dashboard</a>` : ''}
                        <a href="#" class="navbar-link" onclick="App.navigate('features')">Features</a>
                    </div>
                    
                    <div class="navbar-auth">
                        ${user 
                            ? `<span class="user-greeting">Hello, ${user.name || 'User'}</span>
                               <button class="btn btn-sm btn-outline" onclick="State.logout()">Logout</button>`
                            : `<a href="#" class="navbar-link" onclick="App.navigate('login')">Login</a>
                               <a href="#" class="btn btn-primary btn-sm" onclick="App.navigate('register')">Sign Up</a>`
                        }
                    </div>
                </div>
            </nav>
        `;
    },
    
    // Hero Section
    hero() {
        return `
            <section class="hero">
                <div class="hero-container">
                    <div class="hero-content">
                        <h1>Get Where You Need To Go, <span>Faster</span></h1>
                        <p>Book your ride in seconds with RideGo. Reliable drivers, transparent pricing, and rides for every budget.</p>
                        <div class="hero-actions">
                            ${State.isLoggedIn 
                                ? `<button class="btn btn-primary btn-lg" onclick="App.navigate('book')">Book a Ride</button>`
                                : `<button class="btn btn-primary btn-lg" onclick="App.navigate('register')">Get Started Free</button>
                                   <button class="btn btn-outline btn-lg" onclick="App.navigate('login')">Login</button>`
                            }
                        </div>
                    </div>
                    <div class="hero-image">
                        <svg class="hero-illustration" viewBox="0 0 500 400" fill="none">
                            <circle cx="250" cy="200" r="150" fill="#fff3e0"/>
                            <path d="M150 220 L160 200 Q170 170 200 170 L300 170 Q330 170 340 200 L350 220" stroke="#1a1a2e" stroke-width="4" fill="#ff6b35"/>
                            <path d="M180 170 L190 140 Q200 120 230 120 L270 120 Q300 120 310 140 L320 170" stroke="#1a1a2e" stroke-width="4" fill="none"/>
                            <path d="M195 165 L200 145 Q210 130 235 130 L265 130 Q290 130 300 145 L305 165" fill="#1a1a2e" opacity="0.8"/>
                            <circle cx="190" cy="225" r="25" fill="#1a1a2e"/>
                            <circle cx="190" cy="225" r="15" fill="#6b7280"/>
                            <circle cx="310" cy="225" r="25" fill="#1a1a2e"/>
                            <circle cx="310" cy="225" r="15" fill="#6b7280"/>
                            <circle cx="160" cy="210" r="8" fill="#fbbf24"/>
                            <circle cx="340" cy="210" r="8" fill="#fbbf24"/>
                            <path d="M250 100 C270 100 280 115 280 130 C280 150 250 170 250 170 C250 170 220 150 220 130 C220 115 230 100 250 100" fill="#ef4444"/>
                            <circle cx="250" cy="130" r="12" fill="white"/>
                        </svg>
                    </div>
                </div>
            </section>
        `;
    },
    
    // Features Section
    features() {
        const featureList = [
            { icon: 'clock', title: 'Fast Booking', desc: 'Book your ride in seconds' },
            { icon: 'dollar', title: 'Transparent Pricing', desc: 'No hidden fees or surprises' },
            { icon: 'users', title: 'Verified Drivers', desc: 'Travel with confidence' },
            { icon: 'car', title: 'Multiple Ride Types', desc: 'Economy, Comfort, or XL' },
            { icon: 'map-pin', title: 'Real-time Tracking', desc: 'Know when your driver arrives' },
            { icon: 'headphones', title: '24/7 Support', desc: 'Help available anytime' }
        ];
        
        return `
            <section class="features" id="features">
                <div class="features-container">
                    <h2 class="section-title">Why Choose RideGo?</h2>
                    <p class="section-subtitle">Everything you need for a comfortable, affordable ride</p>
                    <div class="features-grid">
                        ${featureList.map(f => `
                            <div class="feature-card">
                                <div class="feature-icon">
                                    ${this.getIcon(f.icon)}
                                </div>
                                <h3 class="feature-title">${f.title}</h3>
                                <p class="feature-description">${f.desc}</p>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </section>
        `;
    },
    
    getIcon(name) {
        const icons = {
            'clock': '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>',
            'dollar': '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
            'users': '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>',
            'car': '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
            'map-pin': '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
            'headphones': '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22,4 12,14.01 9,11.01"/></svg>'
        };
        return icons[name] || '';
    },
    
    // How It Works Section
    howItWorks() {
        return `
            <section class="how-it-works" id="how-it-works">
                <div class="features-container">
                    <h2 class="section-title">How It Works</h2>
                    <p class="section-subtitle">Get your ride in four simple steps</p>
                    <div class="steps-grid">
                        ${['Create Account', 'Enter Locations', 'Choose Your Ride', 'Confirm & Go'].map((step, i) => `
                            <div class="step-card">
                                <div class="step-number">${i + 1}</div>
                                <h3 class="step-title">${step}</h3>
                                <p class="step-description">${this.getStepDesc(i)}</p>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </section>
        `;
    },
    
    getStepDesc(index) {
        const descs = [
            'Sign up in minutes with your email and phone number.',
            'Enter your pickup and dropoff locations.',
            'Select from Economy, Comfort, or XL based on your needs.',
            'Confirm your booking and get matched with a nearby driver.'
        ];
        return descs[index];
    },
    
    // Footer
    footer() {
        return `
            <footer class="footer">
                <div class="footer-container">
                    <div>
                        <div class="footer-brand">
                            <div class="footer-brand-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                                </svg>
                            </div>
                            RideGo
                        </div>
                        <p class="footer-description">Your reliable ride partner.</p>
                    </div>
                    <div>
                        <h4 class="footer-title">Quick Links</h4>
                        <div class="footer-links">
                            <a href="#" class="footer-link" onclick="App.navigate('home')">Home</a>
                            <a href="#" class="footer-link" onclick="App.navigate('features')">Features</a>
                        </div>
                    </div>
                    <div>
                        <h4 class="footer-title">Support</h4>
                        <div class="footer-links">
                            <a href="#" class="footer-link">Help Center</a>
                            <a href="#" class="footer-link">Contact Us</a>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; 2024 RideGo. All rights reserved.</p>
                </div>
            </footer>
        `;
    },
    
    // Login Form
    loginForm() {
        return `
            <div class="auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <a href="#" class="auth-logo" onclick="App.navigate('home')">
                            <div class="auth-logo-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                                </svg>
                            </div>
                            RideGo
                        </a>
                        <h1 class="auth-title">Welcome Back</h1>
                        <p class="auth-subtitle">Login to your RideGo account</p>
                    </div>
                    
                    <div id="auth-error" class="alert alert-error" style="display: none;"></div>
                    
                    <form id="loginForm" onsubmit="App.handleLogin(event)">
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-input" 
                                   placeholder="Enter your email" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-input" 
                                   placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <span class="btn-text">Login</span>
                            <span class="btn-loader loading" style="display: none;"></span>
                        </button>
                    </form>
                    
                    <div class="auth-footer">
                        <p>Don't have an account? <a href="#" onclick="App.navigate('register')">Sign up here</a></p>
                    </div>
                </div>
            </div>
        `;
    },
    
    // Register Form
    registerForm() {
        return `
            <div class="auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <a href="#" class="auth-logo" onclick="App.navigate('home')">
                            <div class="auth-logo-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                                </svg>
                            </div>
                            RideGo
                        </a>
                        <h1 class="auth-title">Create Account</h1>
                        <p class="auth-subtitle">Join RideGo and start your journey</p>
                    </div>
                    
                    <div id="auth-error" class="alert alert-error" style="display: none;"></div>
                    <div id="auth-success" class="alert alert-success" style="display: none;"></div>
                    
                    <form id="registerForm" onsubmit="App.handleRegister(event)">
                        <div class="form-group">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" id="full_name" name="full_name" class="form-input" 
                                   placeholder="Enter your full name" required minlength="2">
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-input" 
                                   placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-input" 
                                   placeholder="10-digit phone number" required pattern="[0-9]{10}" maxlength="10">
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-input" 
                                   placeholder="Create a password (min 6 characters)" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input" 
                                   placeholder="Re-enter your password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <span class="btn-text">Create Account</span>
                            <span class="btn-loader loading" style="display: none;"></span>
                        </button>
                    </form>
                    
                    <div class="auth-footer">
                        <p>Already have an account? <a href="#" onclick="App.navigate('login')">Login here</a></p>
                    </div>
                </div>
            </div>
        `;
    },
    
    // Dashboard
    dashboard() {
        return `
            <div class="dashboard-container">
                ${Components.navbar()}
                <div class="dashboard-header">
                    <div class="dashboard-content">
                        <div class="welcome-section">
                            <h1 class="welcome-title">Welcome back, ${State.getUser()?.name || 'User'}!</h1>
                            <p class="text-muted">What would you like to do today?</p>
                        </div>
                        
                        <div class="quick-actions">
                            <div class="action-card" onclick="App.navigate('book')">
                                <div class="action-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                                    </svg>
                                </div>
                                <h3 class="action-title">Book a Ride</h3>
                                <p class="action-description">Get where you need to go</p>
                            </div>
                            <div class="action-card" onclick="App.navigate('history')">
                                <div class="action-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/>
                                    </svg>
                                </div>
                                <h3 class="action-title">Ride History</h3>
                                <p class="action-description">View your past rides</p>
                            </div>
                            <div class="action-card">
                                <div class="action-icon">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                    </svg>
                                </div>
                                <h3 class="action-title">Profile</h3>
                                <p class="action-description">Manage your account</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    },
    
    // Book Ride Form
    bookRide() {
        return `
            <div class="dashboard-container">
                ${Components.navbar()}
                <div class="book-ride-container">
                    <div class="booking-form-card">
                        <h2 class="mb-4">Book Your Ride</h2>
                        
                        <div id="booking-error" class="alert alert-error" style="display: none;"></div>
                        <div id="booking-success" class="alert alert-success" style="display: none;"></div>
                        
                        <form id="bookingForm" onsubmit="App.handleBooking(event)">
                            <div class="form-group">
                                <label for="pickup" class="form-label">Pickup Location</label>
                                <input type="text" id="pickup" name="pickup_location" class="form-input" 
                                       placeholder="Enter pickup address" required>
                            </div>
                            <div class="form-group">
                                <label for="dropoff" class="form-label">Dropoff Location</label>
                                <input type="text" id="dropoff" name="dropoff_location" class="form-input" 
                                       placeholder="Enter destination address" required>
                            </div>
                            <div class="form-group">
                                <label for="ride_type" class="form-label">Ride Type</label>
                                <select id="ride_type" name="ride_type" class="form-input" required>
                                    <option value="">Select ride type</option>
                                    <option value="economy">Economy - Base fare</option>
                                    <option value="comfort">Comfort - Premium ride</option>
                                    <option value="xl">XL - For groups</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="distance" class="form-label">Distance (km)</label>
                                <input type="number" id="distance" name="distance" class="form-input" 
                                       placeholder="Enter distance" step="0.1" min="0.1" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block btn-lg">
                                <span class="btn-text">Book Now</span>
                                <span class="btn-loader loading" style="display: none;"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        `;
    }
};

// ============ App Router ============
const App = {
    pages: {
        home: ['index.html', () => Components.navbar() + Components.hero() + Components.features() + Components.howItWorks() + Components.footer()],
        login: ['login.html', () => Components.loginForm()],
        register: ['register.html', () => Components.registerForm()],
        dashboard: ['dashboard.html', () => Components.dashboard()],
        book: ['book.html', () => Components.bookRide()],
        features: ['index.html', () => Components.navbar() + Components.hero() + Components.features() + Components.howItWorks() + Components.footer()]
    },
    
    currentPage: 'home',
    
    navigate(page) {
        if (!this.pages[page]) {
            console.error('Page not found:', page);
            return;
        }
        
        // Check auth for protected pages
        if (['dashboard', 'book', 'history'].includes(page) && !State.isLoggedIn) {
            this.navigate('login');
            return;
        }
        
        this.currentPage = page;
        const [filename, render] = this.pages[page];
        
        // For standalone pages, redirect
        if (filename !== window.location.pathname.split('/').pop()) {
            window.location.href = filename;
            return;
        }
        
        // Render page content
        const content = render();
        const app = document.getElementById('app');
        if (app) {
            app.innerHTML = content;
            this.animatePageIn();
        }
    },
    
    animatePageIn() {
        const cards = document.querySelectorAll('.feature-card, .step-card, .action-card, .auth-card');
        cards.forEach((card, i) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, i * 100);
        });
    },
    
    async handleLogin(e) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        const btnText = btn.querySelector('.btn-text');
        const btnLoader = btn.querySelector('.btn-loader');
        const errorDiv = document.getElementById('auth-error');
        
        // Show loading
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        btn.disabled = true;
        errorDiv.style.display = 'none';
        
        const email = form.email.value;
        const password = form.password.value;
        
        try {
            await API.login(email, password);
            
            State.setUser({ email, name: email.split('@')[0] });
            this.showSuccess('Login successful! Redirecting...');
            
            setTimeout(() => {
                this.navigate('dashboard');
            }, 1000);
        } catch (error) {
            errorDiv.innerHTML = `<span>&times;</span> ${error.message}`;
            errorDiv.style.display = 'flex';
        } finally {
            btnText.style.display = 'inline';
            btnLoader.style.display = 'none';
            btn.disabled = false;
        }
    },
    
    async handleRegister(e) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        const btnText = btn.querySelector('.btn-text');
        const btnLoader = btn.querySelector('.btn-loader');
        const errorDiv = document.getElementById('auth-error');
        const successDiv = document.getElementById('auth-success');
        
        // Validate password match
        if (form.password.value !== form.confirm_password.value) {
            errorDiv.innerHTML = '<span>&times;</span> Passwords do not match';
            errorDiv.style.display = 'flex';
            return;
        }
        
        // Show loading
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        btn.disabled = true;
        errorDiv.style.display = 'none';
        
        try {
            await API.register({
                full_name: form.full_name.value,
                email: form.email.value,
                phone: form.phone.value,
                password: form.password.value,
                confirm_password: form.confirm_password.value
            });
            
            successDiv.innerHTML = '<span>&check;</span> Registration successful! Redirecting to login...';
            successDiv.style.display = 'flex';
            
            setTimeout(() => {
                this.navigate('login');
            }, 2000);
        } catch (error) {
            errorDiv.innerHTML = `<span>&times;</span> ${error.message}`;
            errorDiv.style.display = 'flex';
        } finally {
            btnText.style.display = 'inline';
            btnLoader.style.display = 'none';
            btn.disabled = false;
        }
    },
    
    async handleBooking(e) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        const btnText = btn.querySelector('.btn-text');
        const btnLoader = btn.querySelector('.btn-loader');
        const errorDiv = document.getElementById('booking-error');
        const successDiv = document.getElementById('booking-success');
        
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        btn.disabled = true;
        
        const rideData = {
            pickup_location: form.pickup_location.value,
            dropoff_location: form.dropoff_location.value,
            ride_type: form.ride_type.value,
            distance: form.distance.value
        };
        
        try {
            // Calculate fare based on ride type
            const baseFares = { economy: 50, comfort: 80, xl: 120 };
            const perKmRate = { economy: 10, comfort: 15, xl: 25 };
            const fare = baseFares[rideData.ride_type] + (parseFloat(rideData.distance) * perKmRate[rideData.ride_type]);
            
            const result = await API.bookRide({ ...rideData, fare });
            
            successDiv.innerHTML = `<span>&check;</span> Ride booked successfully! Fare: $${fare.toFixed(2)}`;
            successDiv.style.display = 'flex';
            form.reset();
            
            setTimeout(() => {
                this.navigate('dashboard');
            }, 2000);
        } catch (error) {
            errorDiv.innerHTML = `<span>&times;</span> ${error.message}`;
            errorDiv.style.display = 'flex';
        } finally {
            btnText.style.display = 'inline';
            btnLoader.style.display = 'none';
            btn.disabled = false;
        }
    },
    
    showSuccess(message) {
        const toast = document.createElement('div');
        toast.className = 'toast toast-success';
        toast.innerHTML = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    },
    
    init() {
        // Check current page
        const page = window.location.pathname.split('/').pop().replace('.php', '').replace('.html', '') || 'home';
        this.navigate(page);
        
        // Initialize state
        State.getUser();
    }
};

// Initialize app when DOM is ready
document.addEventListener('DOMContentLoaded', () => App.init());
