<?php
include '../inc/db.php';

// Fetch registered wallets
$query = "SELECT address_usdt, address_btc, address_eth, address_bnb FROM wallet_addresses LIMIT 1";
$result = $conn->query($query);
$wallets = $result->fetch_assoc();
?>

<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Wallet Addresses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    /* Custom styles */
    body {
      background-color: #1a1a1a;
      color: #ffffff;
    }
    .wallet-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
      padding: 20px;
      border-radius: 12px;
      background-color: #2c2c2c;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
    .wallet-icon {
      width: 96px;
      height: 96px;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(124, 58, 237, 0.25);
      background-color: #ede9fe;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
    }
    .wallet-address {
      font-family: 'Courier New', Courier, monospace;
      letter-spacing: 0.03em;
      color: #374151;
      text-align: center;
      width: 100%;
      max-width: 600px; /* Set a maximum width */
      margin-bottom: 10px;
      padding: 10px; /* Add padding for better appearance */
      border: 1px solid #ccc; /* Add border */
      border-radius: 5px; /* Rounded corners */
      background-color: #fff; /* Background color */
      color: #000; /* Text color */
    }
    .copy-icon {
      cursor: pointer;
      margin-left: 10px;
      color: #ffffff;
      background-color: #4CAF50; /* Green background */
      border: none; /* Remove border */
      border-radius: 5px; /* Rounded corners */
      padding: 8px 12px; /* Padding for button */
      transition: background-color 0.3s; /* Transition effect */
    }
    .copy-icon:hover {
      background-color: #45a049; /* Darker green on hover */
    }
    .notification {
      display: none;
      position: fixed;
      top: 20px;
      right: 20px;
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      border-radius: 5px;
      z-index: 1000;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
      <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php';">
        Back 
      </button>
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#depositModal">
        Deposit
      </button>
    </div>

    <h2>Deposit Wallet Addresses</h2>

    <div class="wallet-card" aria-label="USDT Wallet">
      <div class="wallet-icon">
        <img src="../img/usd.jpeg" alt="USDT wallet icon" width="96" height="96" />
      </div>
      <div class="d-flex align-items-center">
        <input type="text" class="wallet-address" id="address-usdt" value="<?php echo htmlspecialchars($wallets['address_usdt']); ?>" readonly />
        <button class="copy-icon" onclick="copyToClipboard('address-usdt')">Copy</button>
      </div>
    </div>

    <div class="wallet-card" aria-label="BTC Wallet">
      <div class="wallet-icon">
        <img src="../img/bc.jpeg" alt="Bitcoin wallet icon" width="96" height="96" />
      </div>
      <div class="d-flex align-items-center">
        <input type="text" class="wallet-address" id="address-btc" value="<?php echo htmlspecialchars($wallets['address_btc']); ?>" readonly />
        <button class="copy-icon" onclick="copyToClipboard('address-btc')">Copy</button>
      </div>
    </div>

    <div class="wallet-card" aria-label="ETH Wallet">
      <div class="wallet-icon">
        <img src="../img/eth.jpeg" alt="Ethereum wallet icon" width="96" height="96" />
      </div>
      <div class="d-flex align-items-center">
        <input type="text" class="wallet-address" id="address-eth" value="<?php echo htmlspecialchars($wallets['address_eth']); ?>" readonly />
        <button class="copy-icon" onclick="copyToClipboard('address-eth')">Copy</button>
      </div>
    </div>

    <div class="wallet-card" aria-label="BNB Wallet">
      <div class="wallet-icon">
        <img src="../img/bnb.jpeg" alt="Binance Coin wallet icon" width="96" height="96" />
      </div>
      <div class="d-flex align-items-center">
        <input type="text" class="wallet-address" id="address-bnb" value="<?php echo htmlspecialchars($wallets['address_bnb']); ?>" readonly />
        <button class="copy-icon" onclick="copyToClipboard('address-bnb')">Copy</button>
      </div>
    </div>

    <!-- Deposit Modal -->
    <div class="modal fade" id="depositModal" tabindex="-1" role="dialog" aria-labelledby="depositModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="depositModalLabel">Deposit Funds</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
           <form action="./deposit_request.php" method="POST" enctype="multipart/form-data">
              <div class="mb-4">
                  <select name="plan" required class="form-control w-full mb-2 p-2 border rounded">
                      <option value="" disabled selected>Select Investment Plan</option>
                      <option value="basic">Basic Plan ($200 - $5,000) +5% Daily</option>
                      <option value="advanced">Advanced Plan ($5,000 - $30,000) +7.5% Daily</option>
                      <option value="professional">Professional Plan ($30,000 - $100,000) +10% Daily</option>
                  </select>
              </div>
              <input type="number" name="amount" placeholder="Enter Amount" required class="form-control mb-2 w-full p-2 border rounded">
              <input type="file" name="proof" required class="form-control mb-2 w-full p-2 border rounded">
              <button type="submit" class="btn btn-primary w-full bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">
                  Deposit
              </button>
          </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Notification -->
    <div class="notification" id="copyNotification">Copied to clipboard!</div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
  <script>
    function copyToClipboard(elementId) {
      var copyText = document.getElementById(elementId);
      copyText.select();
      document.execCommand("copy");

      // Show notification
      var notification = document.getElementById("copyNotification");
      notification.style.display = "block";
      setTimeout(function() {
        notification.style.display = "none";
      }, 2000); // Hide after 2 seconds
    }
  </script>
</body>
</html>
