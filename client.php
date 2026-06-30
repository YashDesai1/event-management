<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPro - Client Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #0f172a; /* Fallback */
            background-image: linear-gradient(135deg, #1e3a8a, #0f172a);
            color: #d1d5db; /* Default light text color */
        }
        .card {
            background: #111827; /* gray-900 */
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.4);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 1px solid #374151; /* gray-700 */
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(0, 0, 0, 0.4);
        }
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            transform: translateY(-1px);
        }
        .nav-item {
            transition: all 0.2s ease;
        }
        .nav-item:hover {
            background-color: #1f2937; /* gray-800 */
        }
        .nav-item.active {
            background-color: #4f46e5; /* indigo-600 */
            color: white;
        }
        .section {
            display: none;
        }
        .section.active {
            display: block;
        }
        .login-container {
            min-height: 100vh;
            background-image: linear-gradient(135deg, #1e3a8a, #0f172a);
            padding: 1rem;
        }
        .dark-input {
            background-color: #374151; /* gray-700 */
            border: 1px solid #4b5563; /* gray-600 */
            color: #f3f4f6; /* gray-100 */
        }
        .dark-input::placeholder {
            color: #9ca3af; /* gray-400 */
        }
        .dark-input:focus {
            --tw-ring-color: #6366f1; /* indigo-500 */
            border-color: transparent;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
        }
        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .ticket-modal {
            background: #111827;
            border: 1px solid #374151;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }

        /* Mobile Navigation */
        .mobile-nav-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 40;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .mobile-nav-menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: #111827; /* Dark background for mobile menu */
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            z-index: 50;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
            overflow-y: auto;
        }
        .mobile-nav-menu.open {
            transform: translateX(0);
        }

        @media (max-width: 1024px) {
            .desktop-nav { display: none !important; }
            #mobileMenuBtn { display: block !important; }
        }
        @media (min-width: 1025px) {
            #mobileMenuBtn { display: none !important; }
            .desktop-nav { display: flex !important; }
        }
        @media (max-width: 480px) {
            .mobile-nav-menu { width: 100%; }
        }
    </style>
</head>
<body class="font-sans">
    <div id="loginScreen" class="login-container flex items-center justify-center">
        <div class="card p-8 w-full max-w-md mx-4">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-100 mb-2">Welcome Back</h1>
                <p class="text-gray-400">Sign in to your EventPro account</p>
            </div>
            
            <form id="loginForm" class="space-y-6" action="login_save.php" method="post">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                    <input type="email" id="loginEmail" name="email" class="w-full px-4 py-3 rounded-lg focus:ring-2 dark-input" placeholder="Enter your email" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <input type="password" name="password" id="loginPassword" class="w-full px-4 py-3 rounded-lg focus:ring-2 dark-input" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="w-full btn-primary text-white py-3 rounded-lg font-medium">
                    Sign In
                </button>
            </form>
        </div>
    </div>

    <div id="mainApp" class="hidden">
        <header class="bg-gray-900/70 backdrop-blur-sm shadow-lg border-b border-gray-700 sticky top-0 z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-3 sm:py-4">
                    <div class="flex items-center">
                        <button id="mobileMenuBtn" class="lg:hidden mr-3 text-gray-400 hover:text-white focus:outline-none p-2 rounded-lg hover:bg-gray-800 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        
                        <h1 class="text-xl sm:text-2xl font-bold text-indigo-400">EventPro</h1>
                        <span class="hidden sm:inline ml-2 text-gray-500">Client Portal</span>
                    </div>
                    
                    <nav class="hidden lg:flex space-x-1 desktop-nav">
                        <button onclick="showSection('home')" class="nav-item px-3 lg:px-4 py-2 rounded-lg text-sm lg:text-base">🏠 Home</button>
                        <button onclick="showSection('events')" class="nav-item px-3 lg:px-4 py-2 rounded-lg text-sm lg:text-base">📅 Events</button>
                        <button onclick="showSection('eventRegistration')" class="nav-item px-3 lg:px-4 py-2 rounded-lg text-sm lg:text-base">📝 Register</button>
                        <button onclick="showSection('myRegistrations')" class="nav-item px-3 lg:px-4 py-2 rounded-lg text-sm lg:text-base">📋 My Registrations</button>
                    </nav>
                    
                    <div class="flex items-center space-x-2 sm:space-x-4">
                        <span class="hidden sm:inline text-gray-400 text-sm">Welcome, <span id="userName"></span></span>
                        <button onclick="logout()" class="text-red-500 hover:text-red-400 text-sm px-2 py-1 rounded">Logout</button>
                    </div>
                </div>
            </div>
        </header>

        <div id="mobileNavOverlay" class="mobile-nav-overlay"></div>
        
        <div id="mobileNavMenu" class="mobile-nav-menu">
            <div class="p-4 sm:p-6 border-b border-gray-700">
                <div class="flex justify-between items-center">
                    <h2 class="text-lg sm:text-xl font-bold text-indigo-400">EventPro</h2>
                    <button id="closeMobileMenu" class="text-gray-500 hover:text-white p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <p class="text-gray-500 text-xs sm:text-sm mt-1">Client Portal</p>
            </div>
            
            <nav class="p-4 space-y-1">
                <button onclick="showSection('home'); closeMobileNav();" class="w-full text-left px-4 py-3 rounded-lg hover:bg-gray-800 transition-colors flex items-center text-sm sm:text-base">
                    <span class="text-lg sm:text-xl mr-3">🏠</span>
                    <span class="font-medium text-gray-200">Home</span>
                </button>
                <button onclick="showSection('events'); closeMobileNav();" class="w-full text-left px-4 py-3 rounded-lg hover:bg-gray-800 transition-colors flex items-center text-sm sm:text-base">
                    <span class="text-lg sm:text-xl mr-3">📅</span>
                    <span class="font-medium text-gray-200">Events</span>
                </button>
                <button onclick="showSection('eventRegistration'); closeMobileNav();" class="w-full text-left px-4 py-3 rounded-lg hover:bg-gray-800 transition-colors flex items-center text-sm sm:text-base">
                    <span class="text-lg sm:text-xl mr-3">📝</span>
                    <span class="font-medium text-gray-200">Register</span>
                </button>
                <button onclick="showSection('myRegistrations'); closeMobileNav();" class="w-full text-left px-4 py-3 rounded-lg hover:bg-gray-800 transition-colors flex items-center text-sm sm:text-base">
                    <span class="text-lg sm:text-xl mr-3">📋</span>
                    <span class="font-medium text-gray-200">My Registrations</span>
                </button>
            </nav>
            
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-700 bg-gray-900">
                <div class="text-center text-xs sm:text-sm text-gray-500 mb-3">
                    Welcome, <span id="mobileUserName" class="font-medium text-indigo-400"></span>
                </div>
                <button onclick="logout(); closeMobileNav();" class="w-full bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors text-sm font-medium">
                    Logout
                </button>
            </div>
        </div>

        <div id="home" class="section active">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8">
                <div style="background: linear-gradient(135deg, #4338ca 0%, #312e81 100%);" class="rounded-xl sm:rounded-2xl p-4 sm:p-6 lg:p-8 text-white mb-6 sm:mb-8">
                    <div class="max-w-3xl">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-3 sm:mb-4">Discover Amazing Events</h2>
                        <p class="text-base sm:text-lg lg:text-xl mb-4 sm:mb-6 text-indigo-100">Join thousands of professionals in networking, learning, and growing together at our premium events.</p>
                        <button onclick="showSection('events')" class="bg-white text-indigo-600 px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium hover:bg-gray-100 transition-colors text-sm sm:text-base">
                            Explore Events
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
                    <div class="card p-3 sm:p-4 lg:p-6 text-center">
                        <div class="text-2xl sm:text-3xl mb-2">🎯</div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-100" id="activeEventsCount">0</h3>
                        <p class="text-xs sm:text-sm text-gray-400">Active Events</p>
                    </div>
                    <div class="card p-3 sm:p-4 lg:p-6 text-center">
                        <div class="text-2xl sm:text-3xl mb-2">📅</div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-100" id="totalEventsCount">0</h3>
                        <p class="text-xs sm:text-sm text-gray-400">Total Events</p>
                    </div>
                    <div class="card p-3 sm:p-4 lg:p-6 text-center">
                        <div class="text-2xl sm:text-3xl mb-2">👥</div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-100" id="totalRegistrationsCount">0</h3>
                        <p class="text-xs sm:text-sm text-gray-400">Total Registrations</p>
                    </div>
                    <div class="card p-3 sm:p-4 lg:p-6 text-center">
                        <div class="text-2xl sm:text-3xl mb-2">⭐</div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-100">4.7/5</h3>
                        <p class="text-xs sm:text-sm text-gray-400">Average Rating</p>
                    </div>
                </div>

                <div class="card p-4 sm:p-6 lg:p-8">
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-100 mb-4 sm:mb-6 text-center">What Our Attendees Say</h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                        <div class="p-4 sm:p-6 bg-gray-800 rounded-lg">
                            <p class="text-sm sm:text-base text-gray-400 mb-3 sm:mb-4">"Amazing networking opportunities and excellent speakers. Highly recommend!"</p>
                            <div class="flex items-center">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-indigo-500 rounded-full flex items-center justify-center text-white font-bold mr-3 text-sm sm:text-base">Y</div>
                                <div>
                                    <p class="font-medium text-sm sm:text-base text-gray-200">Yash Patel</p>
                                    <p class="text-xs sm:text-sm text-gray-500">Owner & Founder</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 sm:p-6 bg-gray-800 rounded-lg">
                            <p class="text-sm sm:text-base text-gray-400 mb-3 sm:mb-4">"Professional organization and valuable content. Worth every penny!"</p>
                            <div class="flex items-center">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white font-bold mr-3 text-sm sm:text-base">N</div>
                                <div>
                                    <p class="font-medium text-sm sm:text-base text-gray-200">Nihar Koriya</p>
                                    <p class="text-xs sm:text-sm text-gray-500">Software Engineer & Co-Founder</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="events" class="section">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8 gap-4">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-100">All Events</h2>
                    <div class="w-full sm:w-auto">
                        <input type="text" placeholder="Search events..." class="w-full sm:w-64 px-3 sm:px-4 py-2 rounded-lg focus:ring-2 dark-input text-sm sm:text-base">
                    </div>
                </div>

                <div id="eventsContainer" class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                    <div class="text-center py-8">
                        <div class="animate-spin rounded-full h-8 w-8 sm:h-12 sm:w-12 border-b-2 border-indigo-400 mx-auto"></div>
                        <p class="mt-4 text-gray-400 text-sm sm:text-base">Loading events...</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="eventRegistration" class="section">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8">
                <div class="card p-4 sm:p-6 lg:p-8">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-100 mb-6 sm:mb-8">Event Registration</h2>
                    
                    <form id="registrationForm" class="space-y-4 sm:space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Select Event</label>
                                <select id="selectedEvent" class="w-full px-3 sm:px-4 py-2 sm:py-3 rounded-lg focus:ring-2 dark-input text-sm sm:text-base" required>
                                    <option value="">Choose an event...</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Registration Type</label>
                                <select name="registration_type" class="w-full px-3 sm:px-4 py-2 sm:py-3 rounded-lg focus:ring-2 dark-input text-sm sm:text-base" required>
                                    <option value="individual">Individual</option>
                                    <option value="group">Group (3+ people)</option>
                                    <option value="corporate">Corporate</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">First Name</label>
                                <input type="text" name="first_name" class="w-full px-3 sm:px-4 py-2 sm:py-3 rounded-lg focus:ring-2 dark-input text-sm sm:text-base" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Last Name</label>
                                <input type="text" name="last_name" class="w-full px-3 sm:px-4 py-2 sm:py-3 rounded-lg focus:ring-2 dark-input text-sm sm:text-base" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                                <input type="email" name="email" class="w-full px-4 py-3 rounded-lg focus:ring-2 dark-input" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                                <input type="tel" name="phone" class="w-full px-4 py-3 rounded-lg focus:ring-2 dark-input" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Company</label>
                                <input type="text" name="company" class="w-full px-4 py-3 rounded-lg focus:ring-2 dark-input">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Job Title</label>
                                <input type="text" name="job_title" class="w-full px-4 py-3 rounded-lg focus:ring-2 dark-input">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Dietary Restrictions / Special Requirements</label>
                            <textarea name="dietary_restrictions" rows="3" class="w-full px-4 py-3 rounded-lg focus:ring-2 dark-input" placeholder="Please let us know about any dietary restrictions..."></textarea>
                        </div>

                        <div class="bg-gray-800 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-100 mb-4">Registration Summary</h3>
                            <div class="space-y-2 text-gray-300">
                                <div class="flex justify-between">
                                    <span>Event:</span>
                                    <span id="summaryEvent">Please select an event</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Price:</span>
                                    <span id="summaryPrice">₹0</span>
                                </div>
                                <div class="flex justify-between font-bold text-lg border-t border-gray-600 pt-2 text-white">
                                    <span>Total:</span>
                                    <span id="summaryTotal">₹0</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" id="terms" class="rounded border-gray-600 bg-gray-700 text-indigo-500 focus:ring-indigo-500" required>
                            <label for="terms" class="ml-2 text-sm text-gray-400">I agree to the <a href="#" class="text-indigo-400 hover:text-indigo-300">Terms and Conditions</a></label>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-4">
                            <button type="button" class="w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-3 border border-gray-600 rounded-lg text-gray-300 hover:bg-gray-700 transition-colors text-sm sm:text-base">Cancel</button>
                            <button type="submit" class="btn-primary text-white px-6 sm:px-8 py-2 sm:py-3 rounded-lg font-medium text-sm sm:text-base">Complete Registration</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="myRegistrations" class="section">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 sm:mb-8 gap-4">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-100">My Registrations</h2>
                    <button onclick="showSection('eventRegistration')" class="btn-primary text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium text-sm sm:text-base w-full sm:w-auto">
                        Register for New Event
                    </button>
                </div>

                <div id="registrationsContainer" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="text-center py-8">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-400 mx-auto"></div>
                        <p class="mt-4 text-gray-400">Loading your registrations...</p>
                    </div>
                </div>
                        
                <div id="registrationSummary" class="mt-6 sm:mt-8 card p-4 sm:p-6">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-100 mb-4">Registration Summary</h3>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="text-center p-3 sm:p-4 bg-gray-800 rounded-lg">
                            <div id="totalRegistrations" class="text-xl sm:text-2xl font-bold text-blue-400">0</div>
                            <div class="text-xs sm:text-sm text-gray-400">Total Registrations</div>
                        </div>
                        <div class="text-center p-3 sm:p-4 bg-gray-800 rounded-lg">
                            <div id="confirmedRegistrations" class="text-xl sm:text-2xl font-bold text-green-400">0</div>
                            <div class="text-xs sm:text-sm text-gray-400">Confirmed</div>
                        </div>
                        <div class="text-center p-3 sm:p-4 bg-gray-800 rounded-lg">
                            <div id="pendingRegistrations" class="text-xl sm:text-2xl font-bold text-yellow-400">0</div>
                            <div class="text-xs sm:text-sm text-gray-400">Pending</div>
                        </div>
                        <div class="text-center p-3 sm:p-4 bg-gray-800 rounded-lg">
                            <div id="totalSpent" class="text-xl sm:text-2xl font-bold text-gray-300">₹0</div>
                            <div class="text-xs sm:text-sm text-gray-400">Total Spent</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="paymentModal" class="modal">
        <div class="ticket-modal">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-100">Complete Payment</h3>
                    <button onclick="closePaymentModal()" class="text-gray-400 hover:text-white text-2xl">&times;</button>
                </div>
                
                <div class="space-y-6">
                    <div class="border-b border-gray-700 pb-4">
                        <h4 class="text-lg font-bold text-gray-100" id="paymentEventName">Event Name</h4>
                        <p class="text-gray-400" id="paymentEventDate">Event Date</p>
                        <p class="text-lg font-bold text-indigo-400 mt-2" id="paymentAmount">Amount: ₹0</p>
                    </div>
                    
                    <div class="space-y-4">
                        <h5 class="text-lg font-medium text-gray-100">Select Payment Method</h5>
                        <div class="space-y-3">
                            <label class="flex items-center p-4 border border-gray-600 rounded-lg cursor-pointer hover:bg-gray-800">
                                <input type="radio" name="paymentMethod" value="card" class="mr-3 bg-gray-700 border-gray-600" checked>
                                <div class="flex items-center text-gray-200">
                                    <span class="text-2xl mr-3">💳</span>
                                    <div>
                                        <div class="font-medium">Credit/Debit Card</div>
                                        <div class="text-sm text-gray-500">Pay with your card</div>
                                    </div>
                                </div>
                            </label>
                             <label class="flex items-center p-4 border border-gray-600 rounded-lg cursor-pointer hover:bg-gray-800">
                                <input type="radio" name="paymentMethod" value="upi" class="mr-3 bg-gray-700 border-gray-600">
                                <div class="flex items-center text-gray-200">
                                    <span class="text-2xl mr-3">📱</span>
                                    <div>
                                        <div class="font-medium">UPI Payment</div>
                                        <div class="text-sm text-gray-500">Pay via UPI apps</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex space-x-3 pt-4">
                        <button onclick="processPayment()" class="flex-1 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition-colors font-medium">
                            Pay Now
                        </button>
                        <button onclick="closePaymentModal()" class="flex-1 border border-gray-600 text-gray-300 py-3 rounded-lg hover:bg-gray-700 transition-colors">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="ticketModal" class="modal">
        <div class="ticket-modal">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-100">Event Ticket</h3>
                    <button onclick="closeTicketModal()" class="text-gray-400 hover:text-white text-2xl">&times;</button>
                </div>
                
                <div class="space-y-6">
                    <div class="text-center border-b border-gray-700 pb-4">
                        <div class="text-4xl mb-2">🎫</div>
                        <h4 class="text-xl font-bold text-gray-100" id="ticketEventName">Event Name</h4>
                        <p class="text-gray-400" id="ticketEventDate">Event Date</p>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center"><span class="text-gray-400">ID:</span><span class="font-medium text-gray-200" id="ticketRegId"></span></div>
                        <div class="flex justify-between items-center"><span class="text-gray-400">Attendee:</span><span class="font-medium text-gray-200" id="ticketAttendee"></span></div>
                        <div class="flex justify-between items-center"><span class="text-gray-400">Email:</span><span class="font-medium text-gray-200" id="ticketEmail"></span></div>
                        <div class="flex justify-between items-center"><span class="text-gray-400">Location:</span><span class="font-medium text-gray-200" id="ticketLocation"></span></div>
                        <div class="flex justify-between items-center"><span class="text-gray-400">Amount Paid:</span><span class="font-bold text-indigo-400" id="ticketAmount"></span></div>
                        <div class="flex justify-between items-center"><span class="text-gray-400">Status:</span><span class="px-3 py-1 rounded-full text-sm font-medium" id="ticketStatus"></span></div>
                    </div>
                    
                    <div class="flex space-x-3 pt-4">
                        <button onclick="downloadTicket()" class="flex-1 btn-primary text-white py-2 rounded-lg">Download</button>
                        <button onclick="closeTicketModal()" class="flex-1 border border-gray-600 text-gray-300 py-2 rounded-lg hover:bg-gray-700">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // SCRIPT IS UNCHANGED FROM ORIGINAL client.php FOR FUNCTIONALITY
        // Global variable to store user email and registrations
        let currentUserEmail = '';
        let currentRegistrations = [];

        // Login functionality
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            // Show loading state
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.textContent = 'Signing In...';
            submitButton.disabled = true;
            
            // Simple validation
            if (email && password) {
                try {
                    // Create FormData object to send form data
                    const formData = new FormData();
                    formData.append('email', email);
                    formData.append('password', password);
                    
                    // Send data to login_save.php
                    const response = await fetch('login_save.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Show success message based on action
                        if (result.action === 'account_created') {
                            alert('🎉 Account created successfully! Welcome to EventPro.');
                        } else if (result.action === 'login_success') {
                            alert('✅ Login successful! Welcome back to EventPro.');
                        } else {
                            alert('✅ Login successful! Welcome to EventPro.');
                        }

                        // --- ADDED --- Store login state and email in sessionStorage
                        sessionStorage.setItem('isClientLoggedIn', 'true');
                        sessionStorage.setItem('clientEmail', email);
                        
                        // Hide login screen and show main app
                        document.getElementById('loginScreen').classList.add('hidden');
                        document.getElementById('mainApp').classList.remove('hidden');
                        
                        // Set user name and store email
                        const userName = email.split('@')[0];
                        const displayName = userName.charAt(0).toUpperCase() + userName.slice(1);
                        document.getElementById('userName').textContent = displayName;
                        document.getElementById('mobileUserName').textContent = displayName;
                        currentUserEmail = email; // Store email for fetching registrations
                        
                        // Load dashboard stats
                        loadDashboardStats();
                    } else {
                        // Show error message
                        alert('❌ ' + result.message);
                    }
                } catch (error) {
                    console.error('Login error:', error);
                    alert('Login failed. Please try again.');
                }
            } else {
                alert('Please enter valid email and password');
            }
            
            // Reset button state
            submitButton.textContent = originalText;
            submitButton.disabled = false;
        });

        // Navigation functionality
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => section.classList.remove('active'));
            
            // Show selected section
            document.getElementById(sectionId).classList.add('active');
            
            // Update navigation active state
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => item.classList.remove('active'));
            
            // Find and activate the clicked nav item
            const activeNavItems = document.querySelectorAll(`[onclick="showSection('${sectionId}')"]`);
            activeNavItems.forEach(item => item.classList.add('active'));
            
            // Load events when events section is shown
            if (sectionId === 'events') {
                loadEvents();
            }
            
            // Load events for registration form when registration section is shown
            if (sectionId === 'eventRegistration') {
                loadEventsForRegistration();
            }
            
            // Load user registrations when myRegistrations section is shown
            if (sectionId === 'myRegistrations') {
                loadUserRegistrations();
            }
        }

        // Load events from database
        async function loadEvents() {
            try {
                const response = await fetch('get_events.php');
                const result = await response.json();
                
                if (result.success) {
                    displayEvents(result.events);
                } else {
                    document.getElementById('eventsContainer').innerHTML = 
                        '<div class="text-center py-8"><p class="text-red-400">Error loading events: ' + result.message + '</p></div>';
                }
            } catch (error) {
                console.error('Error loading events:', error);
                document.getElementById('eventsContainer').innerHTML = 
                    '<div class="text-center py-8"><p class="text-red-400">Error loading events. Please try again.</p></div>';
            }
        }

        // Load events for registration form
        async function loadEventsForRegistration() {
            try {
                const response = await fetch('get_events.php');
                const result = await response.json();
                
                if (result.success) {
                    populateRegistrationEvents(result.events);
                } else {
                    console.error('Error loading events for registration:', result.message);
                }
            } catch (error) {
                console.error('Error loading events for registration:', error);
            }
        }

        // Populate registration form with events
        function populateRegistrationEvents(events) {
            const eventSelect = document.getElementById('selectedEvent');
            
            // Clear existing options except the first one
            eventSelect.innerHTML = '<option value="">Choose an event...</option>';
            
            // Add events to dropdown
            events.forEach(event => {
                if (event.status !== 'sold-out' && event.status !== 'completed') {
                    const option = document.createElement('option');
                    option.value = event.id;
                    option.textContent = `${event.event_name} - ₹${parseFloat(event.price).toLocaleString()}`;
                    eventSelect.appendChild(option);
                }
            });
        }

        // Load user registrations from database
        async function loadUserRegistrations() {
            try {
                if (!currentUserEmail) {
                    document.getElementById('registrationsContainer').innerHTML = 
                        '<div class="text-center py-8"><p class="text-red-400">Please login to view your registrations.</p></div>';
                    return;
                }
                
                const response = await fetch(`get_registrations.php?email=${encodeURIComponent(currentUserEmail)}`);
                const result = await response.json();
                
                if (result.success) {
                    currentRegistrations = result.registrations; // Store registrations globally
                    displayUserRegistrations(result.registrations);
                    updateRegistrationSummaryStats(result.registrations);
                } else {
                    document.getElementById('registrationsContainer').innerHTML = 
                        '<div class="text-center py-8"><p class="text-red-400">Error loading registrations: ' + result.message + '</p></div>';
                }
            } catch (error) {
                console.error('Error loading registrations:', error);
                document.getElementById('registrationsContainer').innerHTML = 
                    '<div class="text-center py-8"><p class="text-red-400">Error loading registrations. Please try again.</p></div>';
            }
        }

        // Display user registrations dynamically
        function displayUserRegistrations(registrations) {
            const container = document.getElementById('registrationsContainer');
            
            if (registrations.length === 0) {
                container.innerHTML = '<div class="text-center py-8"><p class="text-gray-400">No registrations found. <a href="#" onclick="showSection(\'eventRegistration\')" class="text-indigo-400 hover:text-indigo-300">Register for an event</a></p></div>';
                return;
            }
            
            container.innerHTML = registrations.map(registration => {
                const status = getRegistrationStatus(registration.status);
                const statusClass = getRegistrationStatusClass(registration.status);
                const borderClass = getRegistrationBorderClass(registration.status);
                const formattedDate = registration.event_date ? new Date(registration.event_date).toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }) : 'Date TBD';
                
                return `
                    <div class="card p-6 ${borderClass}">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-100">${registration.event_name}</h3>
                                <p class="text-gray-400">${formattedDate}</p>
                            </div>
                            <span class="px-3 py-1 ${statusClass} rounded-full text-sm font-medium">${status}</span>
                        </div>
                        
                        <div class="space-y-2 mb-4 text-gray-400">
                            <div class="flex items-center text-sm"><span class="mr-2">📍</span><span>${registration.location || 'Location TBD'}</span></div>
                            <div class="flex items-center text-sm"><span class="mr-2">🎫</span><span>ID: REG-${registration.id.toString().padStart(6, '0')}</span></div>
                            <div class="flex items-center text-sm"><span class="mr-2">💰</span><span>Amount: ₹${parseFloat(registration.amount_paid).toLocaleString()}</span></div>
                            <div class="flex items-center text-sm"><span class="mr-2">📅</span><span>Registered: ${new Date(registration.registration_date).toLocaleDateString()}</span></div>
                        </div>
                        
                        <div class="flex space-x-3">${getRegistrationButtons(registration.status, registration.id)}</div>
                    </div>`;
            }).join('');
        }

        function getRegistrationStatus(status) {
            const labels = { confirmed: 'Confirmed', pending: 'Pending', paid: 'Payment Completed', cancelled: 'Cancelled' };
            return labels[status] || 'Unknown';
        }

        function getRegistrationStatusClass(status) {
            const classes = {
                confirmed: 'bg-green-900 text-green-200',
                pending: 'bg-yellow-900 text-yellow-200',
                paid: 'bg-blue-900 text-blue-200',
                cancelled: 'bg-red-900 text-red-200'
            };
            return classes[status] || 'bg-gray-700 text-gray-200';
        }

        function getRegistrationBorderClass(status) {
            const classes = {
                confirmed: 'border-l-4 border-green-500',
                pending: 'border-l-4 border-yellow-500',
                paid: 'border-l-4 border-blue-500',
                cancelled: 'border-l-4 border-red-500'
            };
            return classes[status] || 'border-l-4 border-gray-500';
        }

        function getRegistrationButtons(status, id) {
            switch(status) {
                case 'confirmed': return `<div class="flex w-full space-x-3"><button onclick="showTicketPopup(${id})" class="flex-1 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors py-2">View Ticket</button><button onclick="downloadReceipt(${id})" class="flex-1 border border-gray-600 text-gray-300 rounded-lg hover:bg-gray-700 transition-colors py-2">Receipt</button></div>`;
                case 'pending': return `<button onclick="completePayment(${id})" class="flex-1 bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition-colors">Complete Payment</button><button class="flex-1 border border-red-500 text-red-400 py-2 rounded-lg hover:bg-red-900/50 transition-colors" onclick="cancelRegistration(${id}, this)">Cancel</button>`;
                case 'paid': return `<div class="flex justify-center w-full"><span class="px-4 py-2 bg-blue-900 text-blue-200 rounded-lg text-sm font-medium">Awaiting Admin Confirmation</span></div>`;
                case 'cancelled': return `<button class="flex-1 bg-gray-600 text-gray-400 py-2 rounded-lg cursor-not-allowed" disabled>Cancelled</button>`;
                default: return `<button class="flex-1 bg-gray-600 text-gray-400 py-2 rounded-lg cursor-not-allowed" disabled>No Actions</button>`;
            }
        }

        function updateRegistrationSummaryStats(registrations) {
            document.getElementById('totalRegistrations').textContent = registrations.length;
            document.getElementById('confirmedRegistrations').textContent = registrations.filter(r => r.status === 'confirmed').length;
            document.getElementById('pendingRegistrations').textContent = registrations.filter(r => r.status === 'pending').length;
            const totalSpent = registrations.reduce((sum, r) => sum + parseFloat(r.amount_paid || 0), 0);
            document.getElementById('totalSpent').textContent = `₹${totalSpent.toLocaleString()}`;
        }

        function displayEvents(events) {
            const container = document.getElementById('eventsContainer');
            if (events.length === 0) {
                container.innerHTML = '<div class="text-center py-8"><p class="text-gray-400">No events available at the moment.</p></div>';
                return;
            }
            container.innerHTML = events.map(event => {
                const status = getEventStatus(event);
                const statusClass = getStatusClass(event.status);
                const icon = getEventIcon(event.event_name);
                const formattedDate = new Date(event.event_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
                return `
                    <div class="card p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center">
                                <div class="w-16 h-16 ${icon.bg} rounded-lg flex items-center justify-center text-white text-2xl mr-4">${icon.emoji}</div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-100">${event.event_name}</h3>
                                    <p class="text-gray-400">${formattedDate}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 ${statusClass} rounded-full text-sm font-medium">${status}</span>
                        </div>
                        <p class="text-gray-400 mb-4">${event.description || 'Join us for an amazing event experience.'}</p>
                        <div class="space-y-2 mb-4 text-gray-400">
                            <div class="flex items-center text-sm"><span class="mr-2">📍</span><span>${event.location}</span></div>
                            <div class="flex items-center text-sm"><span class="mr-2">👥</span><span>0/${event.capacity} registered</span></div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold ${event.status === 'sold-out' ? 'text-gray-500' : 'text-indigo-400'}">₹${parseFloat(event.price).toLocaleString()}</span>
                            ${event.status === 'sold-out' ? 
                                '<button disabled class="bg-gray-700 text-gray-400 px-6 py-2 rounded-lg cursor-not-allowed">Sold Out</button>' :
                                `<button onclick="registerForEvent('${event.id}')" class="btn-primary text-white px-6 py-2 rounded-lg">Register Now</button>`
                            }
                        </div>
                    </div>`;
            }).join('');
        }

        function getEventStatus(event) {
            const labels = { active: 'Available', 'registration-open': 'Available', 'sold-out': 'Sold Out', completed: 'Completed' };
            return labels[event.status] || 'Planning';
        }

        function getStatusClass(status) {
            const classes = {
                active: 'bg-green-900 text-green-200',
                'registration-open': 'bg-green-900 text-green-200',
                'sold-out': 'bg-red-900 text-red-200',
                completed: 'bg-gray-800 text-gray-300'
            };
            return classes[status] || 'bg-yellow-900 text-yellow-200';
        }

        function getEventIcon(eventName) {
            const name = eventName.toLowerCase();
            if (name.includes('tech')) return { emoji: '💻', bg: 'bg-blue-600' };
            if (name.includes('marketing')) return { emoji: '📈', bg: 'bg-purple-600' };
            if (name.includes('design')) return { emoji: '🎨', bg: 'bg-green-600' };
            if (name.includes('business')) return { emoji: '💼', bg: 'bg-red-600' };
            return { emoji: '🎯', bg: 'bg-indigo-600' };
        }

        function registerForEvent(eventId) {
            showSection('eventRegistration');
            document.getElementById('selectedEvent').value = eventId;
            updateRegistrationSummary();
        }

        function updateRegistrationSummary() {
            const eventSelect = document.getElementById('selectedEvent');
            const selectedOption = eventSelect.options[eventSelect.selectedIndex];
            if (selectedOption.value) {
                const eventText = selectedOption.text;
                const priceMatch = eventText.match(/₹([\d,]+)/);
                const price = priceMatch ? `₹${priceMatch[1]}` : '₹0';
                document.getElementById('summaryEvent').textContent = eventText.split(' - ')[0];
                document.getElementById('summaryPrice').textContent = price;
                document.getElementById('summaryTotal').textContent = price;
            } else {
                document.getElementById('summaryEvent').textContent = 'Please select an event';
                document.getElementById('summaryPrice').textContent = '₹0';
                document.getElementById('summaryTotal').textContent = '₹0';
            }
        }
        document.getElementById('selectedEvent').addEventListener('change', updateRegistrationSummary);

        document.getElementById('registrationForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const selectedEvent = document.getElementById('selectedEvent');
            const eventName = selectedEvent.options[selectedEvent.selectedIndex].text.split(' - ')[0];
            const eventPrice = document.getElementById('summaryTotal').textContent;
            formData.append('event_name', eventName);
            formData.append('amount_paid', eventPrice.replace('₹', '').replace(',', ''));
            try {
                const response = await fetch('save_registration.php', { method: 'POST', body: formData });
                const result = await response.json();
                if (result.success) {
                    alert('Registration completed successfully! ID: ' + result.registration_id);
                    this.reset();
                    updateRegistrationSummary();
                    showSection('myRegistrations');
                } else {
                    alert('Registration failed: ' + result.message);
                }
            } catch (error) {
                alert('Registration failed. Please try again.');
            }
        });

        function openMobileNav() {
            const overlay = document.getElementById('mobileNavOverlay');
            const menu = document.getElementById('mobileNavMenu');
            if (overlay && menu) {
                overlay.style.display = 'block';
                menu.classList.add('open');
                document.body.style.overflow = 'hidden';
                setTimeout(() => { overlay.style.opacity = '1'; }, 10);
            }
        }
        
        function closeMobileNav() {
            const overlay = document.getElementById('mobileNavOverlay');
            const menu = document.getElementById('mobileNavMenu');
            if (overlay && menu) {
                overlay.style.opacity = '0';
                menu.classList.remove('open');
                document.body.style.overflow = 'auto';
                setTimeout(() => { overlay.style.display = 'none'; }, 300);
            }
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                // --- ADDED --- Clear the login state from sessionStorage
                sessionStorage.removeItem('isClientLoggedIn');
                sessionStorage.removeItem('clientEmail');

                document.getElementById('mainApp').classList.add('hidden');
                document.getElementById('loginScreen').classList.remove('hidden');
                document.getElementById('loginForm').reset();
                closeMobileNav();
            }
        }

        async function cancelRegistration(id, btn) {
            if (!confirm('Are you sure you want to cancel this registration?')) return;
            btn.disabled = true;
            btn.textContent = 'Cancelling...';
            try {
                const response = await fetch('delete_registration.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${encodeURIComponent(id)}`
                });
                const result = await response.json();
                if (result.success) {
                    loadUserRegistrations();
                } else {
                    alert('Failed to cancel: ' + result.message);
                    btn.disabled = false;
                    btn.textContent = 'Cancel';
                }
            } catch (err) {
                alert('Error cancelling registration.');
                btn.disabled = false;
                btn.textContent = 'Cancel';
            }
        }

        async function loadDashboardStats() {
            try {
                const res = await fetch('get_dashboard_stats.php');
                const data = await res.json();
                if (data.success) {
                    document.getElementById('activeEventsCount').textContent = data.active_events;
                    document.getElementById('totalEventsCount').textContent = data.total_events;
                    document.getElementById('totalRegistrationsCount').textContent = data.total_registrations;
                }
            } catch (e) {
                // handle error silently
            }
        }

        function showTicketPopup(registrationId) {
            const registration = findRegistrationById(registrationId);
            if (!registration) return alert('Registration not found');
            document.getElementById('ticketEventName').textContent = registration.event_name;
            document.getElementById('ticketEventDate').textContent = new Date(registration.event_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
            document.getElementById('ticketRegId').textContent = `REG-${String(registration.id).padStart(6, '0')}`;
            document.getElementById('ticketAttendee').textContent = `${registration.first_name} ${registration.last_name}`;
            document.getElementById('ticketEmail').textContent = registration.email;
            document.getElementById('ticketLocation').textContent = registration.location || 'TBD';
            document.getElementById('ticketAmount').textContent = `₹${parseFloat(registration.amount_paid).toLocaleString()}`;
            const statusElement = document.getElementById('ticketStatus');
            statusElement.textContent = getRegistrationStatus(registration.status);
            statusElement.className = `px-3 py-1 rounded-full text-sm font-medium ${getRegistrationStatusClass(registration.status)}`;
            document.getElementById('ticketModal').classList.add('active');
        }
        
        function closeTicketModal() {
            document.getElementById('ticketModal').classList.remove('active');
        }
        
        function downloadTicket() {
            const ticketText = `EVENT TICKET\n============\nEvent: ${document.getElementById('ticketEventName').textContent}\nDate: ${document.getElementById('ticketEventDate').textContent}\nID: ${document.getElementById('ticketRegId').textContent}\nAttendee: ${document.getElementById('ticketAttendee').textContent}`;
            const blob = new Blob([ticketText], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `ticket-${document.getElementById('ticketRegId').textContent}.txt`;
            a.click();
            window.URL.revokeObjectURL(url);
        }
        
        function findRegistrationById(id) {
            return currentRegistrations.find(reg => reg.id == id);
        }
        
        function completePayment(registrationId) {
            const registration = findRegistrationById(registrationId);
            if (!registration) return alert('Registration not found');
            document.getElementById('paymentEventName').textContent = registration.event_name;
            document.getElementById('paymentEventDate').textContent = new Date(registration.event_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
            document.getElementById('paymentAmount').textContent = `Amount: ₹${parseFloat(registration.amount_paid).toLocaleString()}`;
            document.getElementById('paymentModal').setAttribute('data-registration-id', registrationId);
            document.getElementById('paymentModal').classList.add('active');
        }
        
        function closePaymentModal() {
            document.getElementById('paymentModal').classList.remove('active');
        }
        
        async function processPayment() {
            const registrationId = document.getElementById('paymentModal').getAttribute('data-registration-id');
            const payButton = document.querySelector('button[onclick="processPayment()"]');
            payButton.textContent = 'Processing...';
            payButton.disabled = true;
            try {
                await new Promise(resolve => setTimeout(resolve, 1500)); // Simulate delay
                const formData = new FormData();
                formData.append('id', registrationId);
                formData.append('status', 'paid');
                const response = await fetch('update_registration_status.php', { method: 'POST', body: formData });
                const result = await response.json();
                if (result.success) {
                    alert('Payment successful! Awaiting admin confirmation.');
                    closePaymentModal();
                    loadUserRegistrations();
                } else {
                    alert('Payment failed: ' + (result.message || 'Unknown error'));
                }
            } catch (error) {
                alert('Payment failed: ' + error.message);
            } finally {
                payButton.textContent = 'Pay Now';
                payButton.disabled = false;
            }
        }
        
        document.getElementById('ticketModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeTicketModal(); });
        document.getElementById('paymentModal').addEventListener('click', e => { if (e.target === e.currentTarget) closePaymentModal(); });

        function downloadReceipt(registrationId) {
            const reg = findRegistrationById(registrationId);
            if (!reg) return alert('Registration not found');
            const receipt = `PAYMENT RECEIPT\n===============\n\nReceipt No: RCPT-${String(registrationId).padStart(6, '0')}\nDate: ${new Date().toLocaleString()}\n\nEvent: ${reg.event_name}\nAmount Paid: ₹${parseFloat(reg.amount_paid || 0).toLocaleString()}\nStatus: ${getRegistrationStatus(reg.status)}`; 
            const blob = new Blob([receipt], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `receipt-RCPT-${String(registrationId).padStart(6, '0')}.txt`;
            a.click();
            window.URL.revokeObjectURL(url);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // --- ADDED --- Check for a saved login session on page load
            if (sessionStorage.getItem('isClientLoggedIn') === 'true') {
                const email = sessionStorage.getItem('clientEmail');
                if (email) {
                    // Hide login and show the main app
                    document.getElementById('loginScreen').classList.add('hidden');
                    document.getElementById('mainApp').classList.remove('hidden');

                    // Restore the user's state from the saved email
                    currentUserEmail = email;
                    const userName = email.split('@')[0];
                    const displayName = userName.charAt(0).toUpperCase() + userName.slice(1);
                    document.getElementById('userName').textContent = displayName;
                    document.getElementById('mobileUserName').textContent = displayName;
                }
            }
            
            document.querySelectorAll(`[onclick="showSection('home')"]`).forEach(item => item.classList.add('active'));
            loadDashboardStats();
            document.getElementById('mobileMenuBtn')?.addEventListener('click', e => { e.stopPropagation(); openMobileNav(); });
            document.getElementById('closeMobileMenu')?.addEventListener('click', e => { e.stopPropagation(); closeMobileNav(); });
            document.getElementById('mobileNavOverlay')?.addEventListener('click', closeMobileNav);
        });

        document.querySelector('input[placeholder="Search events..."]').addEventListener('input', function(e) {
            const searchTerm = e.target.value.trim().toLowerCase();
            fetch('get_events.php').then(res => res.json()).then(result => {
                if (result.success) {
                    const filtered = result.events.filter(event =>
                        event.event_name.toLowerCase().includes(searchTerm) ||
                        (event.description || '').toLowerCase().includes(searchTerm) ||
                        (event.location || '').toLowerCase().includes(searchTerm)
                    );
                    displayEvents(filtered);
                }
            });
        });
    </script>
</body>
</html>
