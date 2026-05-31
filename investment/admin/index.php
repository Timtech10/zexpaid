<?php 
session_start();

// Include your existing database connection file
include '../inc/db.php';

// Check if user_id is set in session (assuming you store user id in session)
if (!isset($_SESSION['user_id'])) {
    // Not logged in or session expired, redirect to login
    header("Location: ../auth/admin.php");
    exit;
}

try {
    // Fetch user data from database using user_id from session
    $stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']); // Assuming user_id is an integer
    $stmt->execute();
    $result = $stmt->get_result();
    $userData = $result->fetch_assoc();

    if ($userData) {
        // Store sanitized user data in session variables
        $_SESSION['full_name'] = htmlspecialchars($userData['full_name'], ENT_QUOTES, 'UTF-8');
        $_SESSION['email'] = htmlspecialchars($userData['email'], ENT_QUOTES, 'UTF-8');
    } else {
        // User not found in database, redirect to login
        header("Location: ../auth/admin_login.php");
        exit;
    }
} catch (Exception $e) {
    echo "Database error: " . htmlspecialchars($e->getMessage());
    exit;
}

// Now retrieve sanitized session variables for display
$fullName = $_SESSION['full_name'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin-Dashboard</title>
    <link rel="stylesheet" href="./admin.css">
    <style>
        /* Add your styles here */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            overflow-y: auto; /* Enable vertical scrolling */
            height: 100vh; /* Full height */
        }

        .app-container {
            display: flex;
            height: calc(100vh - 50px); /* Adjust height for header */
            overflow: hidden; /* Prevent overflow */
        }

        .content {
            flex: 1;
            overflow-y: auto; /* Enable vertical scrolling for content */
            padding: 20px;
            background-color: #f4f4f4; /* Light background for content */
        }

        /* Custom scrollbar styles */
        ::-webkit-scrollbar {
            width: 8px; /* Width of the scrollbar */
        }

        ::-webkit-scrollbar-thumb {
            background: #888; /* Color of the scrollbar thumb */
            border-radius: 4px; /* Rounded corners */
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555; /* Darker color on hover */
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1; /* Color of the scrollbar track */
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .app-container {
                flex-direction: column; /* Stack sidebar and content on smaller screens */
            }
        }
    </style>

    
    

       
</head>
<body>
    <div id="google_translate_element" aria-label="Website language selector"></div>

    <canvas id="network-canvas" aria-hidden="true"></canvas>

    <!-- Hamburger Menu Button -->
    <button id="hamburger" aria-label="Toggle menu" aria-expanded="false" class="hamburger" aria-controls="sidebar">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>

    <!-- Scroll to Top Button -->
    <button id="scroll-to-top" aria-label="Scroll to Top" class="scroll-to-top" hidden tabindex="0">↑</button>

    <header class="topbar" role="banner">
        <div class="container">
            <div class="logo" aria-label="Dashboard Logo">Admin Dashboard</div>
        </div>
    </header>
    <div class="app-container">
        <aside id="sidebar" class="sidebar" role="complementary" aria-label="Dashboard Navigation">
            <nav>
                <a href="fetch_user.php" style="text-decoration: none;">
                    <button type="button" id="nav-users" data-page="" class="active" aria-current="page" aria-controls="panel-users" tabindex="0" aria-label="Users">
                        <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width:24px; height:24px;">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM12 14c-4.41 0-8 2.69-8 6v2h16v-2c0-3.31-3.59-6-8-6z"></path>
                        </svg>
                        Users
                    </button>
                 </a>
                <a href="wallets.php" style="text-decoration: none;">
                        <button type="button" id="nav-wallets" data-page="" class="active" aria-current="page" aria-controls="panel-wallets" tabindex="0" aria-label="Wallets">
                            <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                                <path d="M21 7H3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2z"></path>
                                <path d="M16 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"></path>
                                <path d="M22 7v2"></path>
                            </svg>
                            Wallets
                        </button>
                 </a>  
                  <a href="fetch_deposits.php" style="text-decoration: none;">
                    <button type="button" id="nav-deposit" data-page="" aria-controls="panel-deposit" tabindex="-1" aria-label="Deposit">
                        <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 1v22"></path>
                            <polyline points="19 8 12 15 5 8"></polyline>
                        </svg>
                        Deposits
                    </button>
                    
                 </a>
                 <a href="fetch_withdrawals.php" style="text-decoration: none;">
                    <button type="button" id="nav-withdraw" data-page="fetch_withdraw.php" aria-controls="panel-withdraw" tabindex="-1" aria-label="Withdraw">
                        <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 23V1"></path>
                            <polyline points="5 16 12 9 19 16"></polyline>
                        </svg>
                        Withdrawals
                    </button>
                </a>
            <a href="edit_wallet_balance.php" style="text-decoration: none;">
                <button type="button" id="nav-edit-balance" data-page="edit_wallet_balance.php"
                    aria-label="Edit Wallet Balance">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        viewBox="0 0 24 24">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <path d="M16 12h2"></path>
                        <path d="M14 3h-4a2 2 0 0 0-2 2"></path>
                    </svg>
                    Edit Balance
                </button>
            </a>

                 <a href="view_post.php" style="text-decoration: none;">
                    <button type="button" id="nav-updates" data-page="" aria-controls="panel-updates" tabindex="-1" aria-label="Updates or Notifications">
                        <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M18 8a6 6 0 00-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 01-3.46 0"></path>
                        </svg>
                        Post Updates
                    </button>
                </a>

                <button 
                    type="button" 
                    id="nav-analytics" 
                    onclick="window.location.href='analytics.php'" 
                    aria-controls="panel-analytics" 
                    tabindex="-1" 
                    aria-label="Analytics" 
                    style="display: flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 4px; border: none; background-color: #1f2937; color: white; font-size: 16px; cursor: pointer;">
                    <svg 
                        stroke="currentColor" 
                        fill="none" 
                        stroke-width="2" 
                        stroke-linecap="round" 
                        stroke-linejoin="round" 
                        viewBox="0 0 24 24" 
                        style="width: 20px; height: 20px;">
                        <path d="M3 17l6-6 4 4 8-8"></path>
                    </svg>
                    Analytics
                </button>

                <button type="button" id="nav-logout" class="logout" aria-label="Log out" onclick="window.location.href='../auth/admin_login.php';">
                    <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Sign Out
                </button>

            </nav>
        </aside>
        <main class="content" role="main">
            <section id="panel-users" aria-live="polite">
                <!-- Section start -->
                 <h1>Welcome, <?php echo $fullName;?></h1>
                <p>Manage your platform effectively</p>
                <p>Your Registered Email is <?php echo $email;?></p>
                <section id="user-content" aria-live="polite">
                    <!-- User content will be loaded here -->
                </section>
                 <!-- Section end -->
                <div class="card-metrics" role="region" aria-label="Dashboard Metrics">
                    <div class="card" tabindex="0" aria-label="Registered Users">
                        <h3>
                            <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width:24px; height:24px;">
                                <path d="M5.121 17.804A7 7 0 0 1 11 15a7 7 0 0 1 5.879 2.804"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            Registered Users
                        </h3>
                        <div class="value">1,254</div>
                        <p>Total active registered users</p>
                    </div>
                    <div class="card" tabindex="0" aria-label="Total Deposits">
                        <h3>
                            <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width:24px; height:24px;">
                                <path d="M12 1v22"></path>
                                <polyline points="19 8 12 15 5 8"></polyline>
                            </svg>
                            Total Deposits
                        </h3>
                        <div class="value">$462,800</div>
                        <p>All deposits to date</p>
                    </div>
                    <div class="card" tabindex="0" aria-label="Total Withdrawals">
                        <h3>
                            <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width:24px; height:24px;">
                                <path d="M12 23V1"></path>
                                <polyline points="5 16 12 9 19 16"></polyline>
                            </svg>
                            Total Withdrawals
                        </h3>
                        <div class="value">$312,500</div>
                        <p>All withdrawals to date</p>
                    </div>
                    <div class="card" tabindex="0" aria-label="Post Updates">
                        <h3>
                            <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width:24px; height:24px;">
                                <path d="M18 8a6 6 0 00-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 01-3.46 0"></path>
                            </svg>
                            Post Updates
                        </h3>
                        <div class="value">24</div>
                        <p>Updates posted this month</p>
                    </div>
                    <div class="card" tabindex="0" aria-label="Analytics">
                        <h3>
                            <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width:24px; height:24px;">
                                <path d="M3 17l6-6 4 4 8-8"></path>
                            </svg>
                            Analytics
                        </h3>
                        <div class="value">Active</div>
                        <p>System analytics status</p>
                    </div>
                    <div class="card" tabindex="0" aria-label="Sign Out">
                        <h3>
                            <svg stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="width:24px; height:24px;">
                                <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Sign Out
                        </h3>
                        <div class="value">-</div>
                        <p>Click to sign out</p>
                        <button type="button" onclick="alert('Signing out...')" style="margin-top: auto; background:#ef4444; border:none; color:#fff; font-weight: 700; padding: 8px 12px; border-radius: 6px; cursor: pointer; transition: background-color 0.3s ease;">Sign Out</button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Function to load content dynamically based on button clicks
        function loadContent(page) {
            const userContentSection = document.getElementById('user-content');

            // Use Fetch API to load the content
            fetch(page)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text();
                })
                .then(data => {
                    userContentSection.innerHTML = data; // Load the fetched content into the section
                })
                .catch(error => {
                    console.error('There was a problem with the fetch operation:', error);
                    userContentSection.innerHTML = '<p>Error loading content.</p>';
                });
        }

        // Event listeners for navigation buttons
        document.getElementById('nav-users').addEventListener('click', function() {
            loadContent(this.getAttribute('data-page'));
        });

        document.getElementById('nav-wallets').addEventListener('click', function() {
            loadContent(this.getAttribute('data-page'));
        });

        document.getElementById('nav-deposit').addEventListener('click', function() {
            loadContent(this.getAttribute('data-page'));
        });

        document.getElementById('nav-withdraw').addEventListener('click', function() {
            loadContent(this.getAttribute('data-page'));
        });

        document.getElementById('nav-updates').addEventListener('click', function() {
            loadContent(this.getAttribute('data-page'));
        });

        // Hamburger toggle for sidebar on small screens
        const hamburger = document.getElementById('hamburger');
        const sidebar = document.getElementById('sidebar');

        hamburger.addEventListener('click', () => {
            sidebar.classList.toggle('visible');
            const expanded = hamburger.getAttribute('aria-expanded') === 'true' || false;
            hamburger.setAttribute('aria-expanded', !expanded);
        });

        // Scroll to top button behavior
        const scrollToTopBtn = document.getElementById('scroll-to-top');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollToTopBtn.hidden = false;
            } else {
                scrollToTopBtn.hidden = true;
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            scrollToTopBtn.blur();
        });
    </script>
</body>
</html>

