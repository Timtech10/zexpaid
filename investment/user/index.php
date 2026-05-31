<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/user_login.php");
    exit();
}

include '../inc/db.php'; // Include database connection

$userId = $_SESSION['user_id']; // Get the user ID from the session

// Fetch user details including wallet balance and referral code
$stmt = $conn->prepare("SELECT full_name, wallet_balance, referral_code FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($fullName, $walletBalance, $referralCode);
$stmt->fetch();
$stmt->close();

if (empty($fullName)) {
    echo "User details not found.";
    exit();
}

// Fetch total profit for the user
$totalProfit = 0;
$totalStmt = $conn->prepare("SELECT SUM(profit) AS total FROM daily_profits WHERE user_id = ?");
$totalStmt->bind_param("i", $userId);
$totalStmt->execute();
$totalStmt->bind_result($totalProfit);
$totalStmt->fetch();
$totalStmt->close();
?>


<!--Updated Dashboard-->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <!-- Tailwind for utility (for scroll and spacing) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Chart Js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  :root {
    --bg-color: #0a1a35;
    --card-bg-color: #2f2f9f;
    --card-bg-color-alt: #2c2c7c;
    --text-primary: #a7c3ff;
    --text-secondary: #dde6f7;
    --highlight-color: #5865f2;
    --scrollbar-bg: #1a1a40;
    --scrollbar-thumb: #3949ab;
  }

  body {
    background-color: var(--bg-color);
    color: var(--text-primary);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    overflow-x: hidden;
    height: 100vh;
    margin: 0;
  }

  ::-webkit-scrollbar {
    width: 12px;
    height: 12px;
    background-color: var(--scrollbar-bg);
  }

  ::-webkit-scrollbar-thumb {
    background-color: var(--scrollbar-thumb);
    border-radius: 14px;
    border: 3px solid var(--scrollbar-bg);
  }

  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 250px;
    background-color: var(--card-bg-color-alt);
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.25);
    transform: translateX(-100%);
    transition: transform 0.3s ease;
    z-index: 1040;
    padding: 1rem;
    font-weight: 600;
    color: var(--text-secondary);
  }

  .sidebar.open {
    transform: translateX(0);
  }

  .hamburger {
    cursor: pointer;
    font-size: 1.5rem;
    color: var(--text-primary);
    border: none;
    background: none;
  }

  header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
  }

  .logout-btn {
    background-color: #e74c3c;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    font-weight: 600;
    transition: background-color 0.3s ease;
  }

  .logout-btn:hover {
    background-color: #c0392b;
  }

  .card-primary {
    background-color: var(--card-bg-color);
    color: var(--text-secondary);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  }

  .card-secondary {
    background-color: var(--card-bg-color-alt);
    color: var(--text-secondary);
    border-radius: 12px;
    padding: 1rem;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
  }

  .amount {
    font-size: 2rem;
    font-weight: bold;
  }

  .notification-icon {
    position: relative;
  }

  .avatar {
    border-radius: 50%;
    width: 40px;
    height: 40px;
  }

  .notification-count {
    position: absolute;
    top: -5px;
    right: -10px;
    background-color: red;
    color: white;
    font-size: 0.75rem;
    padding: 2px 6px;
    border-radius: 50%;
  }

  main.content {
    transition: margin-left 0.3s ease;
    padding-bottom: 3rem;
  }

  main.content.shifted {
    margin-left: 250px;
  }

  @media (max-width: 576px) {
    .sidebar {
      width: 200px;
    }

    main.content.shifted {
      margin-left: 200px;
    }
  }

  .activity-card {
    margin-top: 1rem;
    margin-bottom: 1rem;
    display: none; /* Initially hidden */
  }

  .social-icons {
    position: fixed;
    bottom: 20px;
    z-index: 1050;
  }

  .social-icons .telegram {
    left: 10px;
    background-color: #0088cc;
    color: white;
    border-radius: 50%;
    padding: 10px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .social-icons .whatsapp {
    right: 10px;
    background-color: #25D366;
    color: white;
    border-radius: 50%;
    padding: 10px;
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .social-icons .telegram:hover,
  .social-icons .whatsapp:hover {
    opacity: 0.8;
  }

  .blinking {
    animation: blinking 1s infinite;
  }

  @keyframes blinking {
    0% { opacity: 1; }
    50% { opacity: 0; }
    100% { opacity: 1; }
  }

  /* Sidebar Menu Styles */
  .sidebar ul {
    list-style-type: none; /* Remove default list styling */
    padding: 0; /* Remove default padding */
    margin: 0; /* Remove default margin */
  }

  .sidebar li {
    margin: 1rem 0; /* Space between items */
  }

  .sidebar a {
    text-decoration: none; /* Remove underline */
    color: var(--text-secondary); /* Use secondary text color */
    padding: 0.5rem 1rem; /* Add padding for clickable area */
    border-radius: 5px; /* Rounded corners */
    transition: background-color 0.3s ease; /* Smooth background transition */
  }

  .sidebar a:hover {
    background-color: var(--highlight-color); /* Highlight color on hover */
    color: white; /* Change text color on hover */
  }
</style>

</head>

<body>
  <!-- Sidebar -->
 <nav class="sidebar" id="sidebar">
  <h2>User Menu</h2>
  <ul>
    <li><a href="index.php">Dashboard</a></li>
    <li><a href="fetchwallet.php">Deposit</a></li>
    <li><a href="fetchpost.php">Updates</a></li>
    <li><a href="withdraw.php">Withdraw</a></li>
    <li><a href="https://zexpaids.com/investment/auth/user_login.php">Logout</a></li>
  </ul>
</nav>

  <!-- Main content -->
  <div class="container-fluid">
    <header>
      <button class="hamburger" id="hamburgerBtn" aria-label="Open sidebar">
        <i class="bi bi-list"></i>
      </button>
      <div><strong>User Dashboard</strong></div>
      <button class="logout-btn" onclick="location.href='https://zexpaids.com/investment/auth/user_login.php'">Logout</button>
    </header>

    <main class="content" id="dashboardContent">
      <div class="card-primary">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <div>
            <p>Welcome back, <strong> <?php echo htmlspecialchars($fullName); ?> to Zexpaids!</strong></p>
            <p class="small">Manage your investments with ease. Our platform offers intuitive tools to help you make informed decisions and achieve your financial goals.</p>
            <p class="small mt-2">Here's your investment summary</p>
          </div>
          <div class="notification-icon">
            <img src="../img/zexpaids.new.jpeg" alt="Avatar" class="avatar" />
            <div class="notification-count">9</div>
          </div>
        </div>
      </div>

      <div id="activityContainer"></div>

      <div class="card-secondary">
        <p class="small mb-1">Available Balance</p>
        <p class="amount mb-1"><div class="value">$<?= number_format($walletBalance, 2) ?></div></p>
        <p class="small">(Welcome Bonus - $50)</p>
        
        <!-- Highlight Section: Must Watch Area -->
                <!-- Profit Display Section -->
        <div class="my-3 p-3 rounded position-relative" style="background-color: #ffe6e6; border-left: 5px solid #ff4d4d; overflow: hidden;">
            <h4 class="mb-2" style="color: #cc0000; font-weight: bold;">
                Must Watch Area
            </h4>
            
            <!-- Animated Daily Total Profit -->
            <p id="profit-display" style="color: #1abc9c; font-size: 1.8rem; font-weight: bold;">
                Daily Total Profit: $<?= number_format($totalProfit, 2) ?>
            </p>
        
            <!-- PNL % change -->
            <span id="pnl-change" style="
                position: absolute;
                bottom: 10px;
                right: 15px;
                font-size: 0.9rem;
                color: #e60000;
                font-weight: bold;
                background-color: rgba(255,255,255,0.6);
                padding: 2px 8px;
                border-radius: 8px;
                animation: fadePulse 1.2s infinite;
            ">
                +0.0200% 📈
            </span>
        </div>
        
        <!-- Profit Simulation Script -->
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const profitElement = document.getElementById("profit-display");
                const pnlElement = document.getElementById("pnl-change");
        
                let currentProfit = parseFloat(profitElement.innerText.replace(/[^0-9.]/g, ''));
                
                function updateSimulation() {
                    // Simulate large random profit increase (100 to 600 units)
                    let increment = Math.floor(Math.random() * 500) + 100;
                    currentProfit += increment;
                    profitElement.innerText = "Daily Total Profit: $" + currentProfit.toLocaleString();
        
                    // Simulate a larger visible PNL %
                    let randomPnl = (Math.random() * 2 + 0.5).toFixed(4); // e.g. 0.5% to 2.5%
                    pnlElement.innerText = `+${randomPnl}% 📈`;
                }
        
                // Update every 2.5 seconds
                setInterval(updateSimulation, 2500);
            });
        </script>
        
        <!-- CSS Animation -->
        <style>
        @keyframes fadePulse {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.1); }
            100% { opacity: 1; transform: scale(1); }
        }
        </style>

    

  <!-- Social Icons as CTA Buttons -->
  <div class="social-icons">
  <!--  <a href="https://t.me/yourtelegramusername" target="_blank" class="telegram" title="Chat with us on Telegram">-->
  <!--    <i class="bi bi-telegram" style="font-size: 24px;"></i>-->
  <!--  </a>-->
    <a href="https://wa.me/18483602772?text=Hello%20I%20am%20interested%20in%20your%20investment%20platform" target="_blank" class="whatsapp" title="Chat with us on WhatsApp">
      <i class="bi bi-whatsapp" style="font-size: 24px;"></i>
    </a>

  </div>

  <!-- Referral Link Section -->
  <div class="referral-card">
    <h3>Your Referral Link</h3>
    <div class="value">
      <div class="input-group">
        <input type="text" id="referralLink" class="form-control"
               value="https://zexpaids.com/investment/auth/user_register.php?ref=<?= htmlspecialchars($referralCode) ?>" readonly>
        <div class="input-group-append">
          <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">
            <i class="bi bi-clipboard"></i>
          </button>
        </div>
      </div>
      <div id="copyMessage" class="mt-2 text-success" style="display: none;">Copied successfully!</div>
    </div>
  </div>

  <style>
    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card h4 {
        font-size: 1.5rem;
        color: #343a40; /* Darker text for headings */
    }

    .value {
        font-size: 2rem;
        font-weight: bold;
        color: #28a745; /* Green color for positive values */
    }

    .growth-indicator {
        display: flex;
        align-items: center;
        font-size: 1rem;
        color: #6c757d; /* Muted text color */
    }

    .growth-indicator svg {
        margin-right: 5px;
    }

    .text-muted {
        color: #6c757d; /* Consistent muted text color */
    }

    .table {
        margin-top: 20px;
    }

    .table th {
        background-color: #e9ecef; /* Light gray for table headers */
        color: #495057; /* Darker text for table headers */
    }

    .table td {
        vertical-align: middle;
    }

    .profit {
        color: #28a745; /* Green for profit */
    }

    .table-responsive {
        overflow-x: auto; /* Allow horizontal scrolling on small screens */
    }

    /* Button Styles */
    .btn-link {
        color: #007bff; /* Bootstrap primary color */
        text-decoration: none;
    }

    .btn-link:hover {
        text-decoration: underline; /* Underline on hover */
    }
</style>


  <!-- Dashboard Metrics -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card p-3">
                    <h4>Total Investment</h4>
                    <div class="value" id="total-investment">$24,750</div>
                    <div class="growth-indicator">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z"/>
                        </svg>
                        12.5% this month
                    </div>
                    <p class="text-muted mt-2">Across all your portfolios</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h4>Current Profit</h4>
                    <div class="value profit" id="current-profit">$3,125</div>
                    <div class="growth-indicator">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z"/>
                        </svg>
                        8.2% from last week
                    </div>
                    <p class="text-muted mt-2">Realized and unrealized gains</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h4>Dividends</h4>
                    <div class="value" id="dividends">$450</div>
                    <div class="growth-indicator">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-up" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 15a.5.5 0 0 0 .5-.5V2.707l3.146 3.147a.5.5 0 0 0 .708-.708l-4-4a.5.5 0 0 0-.708 0l-4 4a.5.5 0 1 0 .708.708L7.5 2.707V14.5a.5.5 0 0 0 .5.5z"/>
                        </svg>
                        3.1% quarterly
                    </div>
                    <p class="text-muted mt-2">Next payout in 18 days</p>
                </div>
            </div>
        </div>


        <style>
            canvas {
            transition: all 0.5s ease-in-out;
            }

            .growth-card {
            background: linear-gradient(135deg, #eef2f3, #cfd9df);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease-in-out;
            }

            .growth-card:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            }

            .chart-title {
            text-align: center;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            font-size: 1.5rem;
            }

            .chart-container {
            position: relative;
            width: 100%;
            max-height: 300px;
            height: 250px;
            }

        </style>

        <!-- Charts and Additional Info -->
        <div class="row g-4 mb-4">
            <div class="col-md-8">
                <div class="card p-3">
                    <h4>Portfolio Growth</h4>
                    <div class="chart-wrapper">
                    <canvas id="growthChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <h4>Recent Activity</h4>
                    <div class="mt-3" id="recent-activity">
                        <div class="activity-item">
                            <div class="d-flex justify-content-between">
                                <strong>Stock Purchase</strong>
                                <small class="text-muted">2 min ago</small>
                            </div>
                            <p class="mb-0">Bought 10 shares of AAPL at $175.50</p>
                        </div>
                        <div class="activity-item">
                            <div class="d-flex justify-content-between">
                                <strong>Dividend Received</strong>
                                <small class="text-muted">1 day ago</small>
                            </div>
                            <p class="mb-0">$42.50 from MSFT</p>
                        </div>
                        <div class="activity-item">
                            <div class="d-flex justify-content-between">
                                <strong>Deposit</strong>
                                <small class="text-muted">3 days ago</small>
                            </div>
                            <p class="mb-0">+$2,000 to your account</p>
                        </div>
                    </div>
                    <button class="btn btn-link p-0 mt-2">View all activity</button>
                </div>
            </div>
        </div>

        <!-- Investment Breakdown -->
        <div class="row">
            <div class="col-12">
                <div class="card p-3">
                    <h4 class="mb-3">Your Investments</h4>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Asset</th>
                                    <th>Shares</th>
                                    <th>Avg Cost</th>
                                    <th>Current</th>
                                    <th>Profit/Loss</th>
                                    <th>Allocation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>AAPL</td>
                                    <td>25</td>
                                    <td>$145.30</td>
                                    <td>$175.50</td>
                                    <td class="profit">+$755.00 (20.8%)</td>
                                    <td>32%</td>
                                </tr>
                                <tr>
                                    <td>MSFT</td>
                                    <td>15</td>
                                    <td>$245.80</td>
                                    <td>$325.10</td>
                                    <td class="profit">+$1,189.50 (32.3%)</td>
                                    <td>28%</td>
                                </tr>
                                <tr>
                                    <td>GOOGL</td>
                                    <td>8</td>
                                    <td>$2,350.00</td>
                                    <td>$2,680.25</td>
                                    <td class="profit">+$2,642.00 (14.0%)</td>
                                    <td>18%</td>
                                </tr>
                                <tr>
                                    <td>BTC</td>
                                    <td>0.25</td>
                                    <td>$42,800.00</td>
                                    <td>$51,200.00</td>
                                    <td class="profit">+$2,100.00 (19.6%)</td>
                                    <td>12%</td>
                                </tr>
                                <tr>
                                    <td>CASH</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>$4,250.50</td>
                                    <td>-</td>
                                    <td>10%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('growthChart').getContext('2d');

  const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
  const data = [1, 4, 9, 16, 25, 36]; // Quadratic shape

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'Growth Rate',
        data: data,
        borderColor: '#007bff',
        backgroundColor: 'rgba(0, 123, 255, 0.1)',
        borderWidth: 2,
        pointRadius: 4,
        pointBackgroundColor: '#007bff',
        tension: 0.5, // smooth curve
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: {
        duration: 1500,
        easing: 'easeOutQuart'
      },
      scales: {
        y: {
          beginAtZero: true
        }
      },
      plugins: {
        legend: {
          display: false
        }
      }
    }
  });
</script>


<footer style="margin-top: 20px; padding: 10px; text-align: center; background-color: #1a1a1a;">
    <hr class="my-4 bg-secondary">
    <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
            <p>&copy; 2023 Your Zexpaids.com Investment. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/25ba5d6c-4b2b-4aa1-aa5f-4c2af24233d9.png" alt="Payment method icons including Visa, Mastercard, and Bitcoin" class="img-fluid">
        </div>
    </div>
</footer>



  <script>
    function copyToClipboard() {
      const input = document.getElementById("referralLink");
      const copyMessage = document.getElementById("copyMessage");

      navigator.clipboard.writeText(input.value).then(() => {
        // Show success message
        copyMessage.style.display = "block";
        // Hide after 3 seconds
        setTimeout(() => {
          copyMessage.style.display = "none";
        }, 3000);
      }).catch(err => {
        console.error("Failed to copy text: ", err);
      });
    }

    // Random data generators
    // Random data generators - Expanded list
const firstNames = [
  'James', 'Maria', 'David', 'Sarah', 'Michael', 'Emma', 'Robert', 'Olivia', 'John', 'Sophia',
  'William', 'Isabella', 'Richard', 'Mia', 'Thomas', 'Charlotte', 'Charles', 'Amelia', 'Daniel', 'Harper',
  'Matthew', 'Evelyn', 'Joseph', 'Abigail', 'Christopher', 'Emily', 'Anthony', 'Elizabeth', 'Mark', 'Sofia',
  'Donald', 'Avery', 'Steven', 'Ella', 'Paul', 'Scarlett', 'Andrew', 'Grace', 'Joshua', 'Chloe',
  'Kenneth', 'Victoria', 'Kevin', 'Madison', 'Brian', 'Luna', 'George', 'Penelope', 'Edward', 'Layla',
  'Ronald', 'Riley', 'Timothy', 'Zoey', 'Jason', 'Nora', 'Jeffrey', 'Lily', 'Ryan', 'Eleanor',
  'Jacob', 'Hannah', 'Gary', 'Lillian', 'Nicholas', 'Addison', 'Eric', 'Aubrey', 'Jonathan', 'Ellie',
  'Stephen', 'Stella', 'Larry', 'Natalie', 'Justin', 'Zoe', 'Scott', 'Leah', 'Brandon', 'Hazel',
  'Benjamin', 'Violet', 'Samuel', 'Aurora', 'Raymond', 'Savannah', 'Gregory', 'Audrey', 'Frank', 'Brooklyn',
  'Alexander', 'Bella', 'Patrick', 'Claire', 'Jack', 'Skylar', 'Dennis', 'Lucy', 'Jerry', 'Paisley'
];

const lastNames = [
  'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Miller', 'Davis', 'Garcia', 'Rodriguez', 'Wilson',
  'Martinez', 'Anderson', 'Taylor', 'Thomas', 'Hernandez', 'Moore', 'Martin', 'Jackson', 'Thompson', 'White',
  'Lopez', 'Lee', 'Gonzalez', 'Harris', 'Clark', 'Lewis', 'Robinson', 'Walker', 'Perez', 'Hall',
  'Young', 'Allen', 'Sanchez', 'Wright', 'King', 'Scott', 'Green', 'Baker', 'Adams', 'Nelson',
  'Hill', 'Ramirez', 'Campbell', 'Mitchell', 'Roberts', 'Carter', 'Phillips', 'Evans', 'Turner', 'Torres',
  'Parker', 'Collins', 'Edwards', 'Stewart', 'Flores', 'Morris', 'Nguyen', 'Murphy', 'Rivera', 'Cook',
  'Rogers', 'Morgan', 'Peterson', 'Cooper', 'Reed', 'Bailey', 'Bell', 'Gomez', 'Kelly', 'Howard',
  'Ward', 'Cox', 'Diaz', 'Richardson', 'Wood', 'Watson', 'Brooks', 'Bennett', 'Gray', 'James',
  'Reyes', 'Cruz', 'Hughes', 'Price', 'Myers', 'Long', 'Foster', 'Sanders', 'Ross', 'Morales',
  'Powell', 'Sullivan', 'Russell', 'Ortiz', 'Jenkins', 'Gutierrez', 'Perry', 'Butler', 'Barnes', 'Fisher'
];

// Function to generate random user
function generateRandomUser() {
  const firstName = firstNames[Math.floor(Math.random() * firstNames.length)];
  const lastName = lastNames[Math.floor(Math.random() * lastNames.length)];
  return `${firstName} ${lastName}`;
}

// Function to create random activity with minimum $200
function createRandomActivity() {
  const activities = [
    { action: 'deposited', minAmount: 200, maxAmount: 5000 },
    { action: 'withdrew', minAmount: 200, maxAmount: 3500 },
    { action: 'invested', minAmount: 250, maxAmount: 4500 },
    { action: 'earned profit of', minAmount: 200, maxAmount: 2000 },
    { action: 'received dividend of', minAmount: 200, maxAmount: 1500 },
    { action: 'made a withdrawal of', minAmount: 200, maxAmount: 4000 },
    { action: 'completed a deposit of', minAmount: 300, maxAmount: 6000 },
    { action: 'transferred', minAmount: 250, maxAmount: 3000 }
  ];
  const randomActivity = activities[Math.floor(Math.random() * activities.length)];
  const amount = (Math.random() * (randomActivity.maxAmount - randomActivity.minAmount) + randomActivity.minAmount).toFixed(2);
  const user = generateRandomUser();
  return `${user} ${randomActivity.action} $${parseFloat(amount).toLocaleString()}`;
}

// Function to display activity
function displayActivity() {
  const activityContainer = document.getElementById('activityContainer');
  activityContainer.innerHTML = ''; // Clear previous activity
  const activityCard = document.createElement('div');
  activityCard.className = 'activity-card card-secondary blinking';
  activityCard.innerHTML = `<p class="small">${createRandomActivity()}</p>`;
  activityContainer.appendChild(activityCard);

  // Show the card with blinking effect
  activityCard.style.display = 'block';

  // Remove the blinking effect after 5 seconds
  setTimeout(() => {
    activityCard.classList.remove('blinking');
  }, 5000);
}

// Generate activity every 5 seconds
setInterval(displayActivity, 5000);

// Hamburger menu functionality
const sidebar = document.getElementById('sidebar');
const hamburgerBtn = document.getElementById('hamburgerBtn');
const dashboardContent = document.getElementById('dashboardContent');

hamburgerBtn.addEventListener('click', () => {
  const isOpen = sidebar.classList.toggle('open');
  if (window.innerWidth > 576) {
    dashboardContent.classList.toggle('shifted', isOpen);
  }
});

window.addEventListener('resize', () => {
  if (window.innerWidth <= 576 && sidebar.classList.contains('open')) {
    sidebar.classList.remove('open');
    dashboardContent.classList.remove('shifted');
  }
});

sidebar.querySelectorAll('a').forEach(item => {
  item.addEventListener('click', () => {
    sidebar.classList.remove('open');
    dashboardContent.classList.remove('shifted');
  });
});

window.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && sidebar.classList.contains('open')) {
    sidebar.classList.remove('open');
    dashboardContent.classList.remove('shifted');
    hamburgerBtn.focus();
  }
});

// Simulate increasing numbers
function animateValue(id, start, end, duration = 2000) {
  const obj = document.getElementById(id);
  let startTimestamp = null;
  const step = (timestamp) => {
    if (!startTimestamp) startTimestamp = timestamp;
    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
    let value;
    if (id.includes('profit') || id.includes('dividend')) {
      value = Math.floor(progress * (end - start) + start);
    } else {
      value = (progress * (end - start) + start).toFixed(2);
    }

    if (id !== 'total-investment' && id !== 'dividends') {
      obj.innerHTML = '$' + value.toLocaleString();
    } else if (id === 'total-investment') {
      obj.innerHTML = '$' + parseFloat(value).toLocaleString('en-US', {maximumFractionDigits: 0});
    } else {
      obj.innerHTML = '$' + value;
    }

    if (progress < 1) {
      window.requestAnimationFrame(step);
    } else {
      // Restart the animation with new random end value
      const newEnd = end + Math.floor(Math.random() * 100) + 50; // Increase end value
      animateValue(id, end, newEnd, duration); // Restart animation
    }
  };
  window.requestAnimationFrame(step);
}

// Initialize values on page load
document.addEventListener('DOMContentLoaded', function() {
  animateValue('total-investment', 18000, 24750);
  animateValue('current-profit', 800, 3125);
  animateValue('dividends', 0, 450);
  
  // Simulate random activity with $200+ amounts
  const activities = [
    '[%user%] just registered with a starting deposit of $%amount%',
    '[%user%] made a new deposit of $%amount%',
    '[%user%] withdrew $%amount% from their account',
    '[%user%] earned $%amount% profit from their investments',
    '[%user%] completed a successful withdrawal of $%amount%',
    '[%user%] invested $%amount% in the stock portfolio',
    '[%user%] received dividend payment of $%amount%',
    '[%user%] deposited $%amount% via bank transfer',
    '[%user%] made a cryptocurrency deposit of $%amount%',
    '[%user%] withdrew profits totaling $%amount%',
    '[%user%] transferred $%amount% to their wallet',
    '[%user%] invested $%amount% in bonds',
    '[%user%] added $%amount% to their investment account'
  ];
  
  function simulateActivity() {
    const message = activities[Math.floor(Math.random() * activities.length)]
      .replace('[%user%]', generateRandomUser())
      .replace('%amount%', (Math.floor(Math.random() * 4800) + 200).toLocaleString());
    
    createNotification(message);
  }
  
  // Run activity every 8-15 seconds
  setInterval(simulateActivity, Math.random() * 7000 + 8000);
  simulateActivity(); // Run initial notification

  // Initialize chart
  const ctx = document.getElementById('growthChart').getContext('2d');
  const growthChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Portfolio Value',
        data: [18000, 19500, 21000, 20200, 23500, 24750],
        backgroundColor: 'rgba(42, 65, 232, 0.1)',
        borderColor: 'rgba(42, 65, 232, 1)',
        borderWidth: 2,
        tension: 0.4,
        fill: true
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: false,
          grid: {
            drawBorder: false
          }
        },
        x: {
          grid: {
            display: false
          }
        }
      }
    }
  });

  // Simulate random price updates every 5 seconds
  setInterval(() => {
    const currentProfit = parseInt(document.getElementById('current-profit').textContent.replace(/[^0-9]/g, ''));
    const newProfit = currentProfit + Math.floor(Math.random() * 50) + 10;
    animateValue('current-profit', currentProfit, newProfit, 1000);
    
    const dividends = parseInt(document.getElementById('dividends').textContent.replace(/[^0-9]/g, ''));
    const newDividends = dividends + Math.floor(Math.random() * 5);
    animateValue('dividends', dividends, newDividends, 1000);
    
    const totalInvestment = parseInt(document.getElementById('total-investment').textContent.replace(/[^0-9]/g, ''));
    const newInvestment = totalInvestment + Math.floor(Math.random() * 100) + 50;
    animateValue('total-investment', totalInvestment, newInvestment, 1000);
  }, 5000);
});
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
