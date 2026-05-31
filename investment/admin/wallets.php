<?php
include '../inc/db.php';

// Fetch registered wallets
$query = "SELECT address_usdt, address_btc, address_eth, address_bnb FROM wallet_addresses LIMIT 1";
$result = $conn->query($query);
$wallets = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $addressUsdt = trim($_POST['address_usdt']);
    $addressBtc = trim($_POST['address_btc']);
    $addressEth = trim($_POST['address_eth']);
    $addressBnb = trim($_POST['address_bnb']);

    // Validate inputs
    $errors = [];
    if (empty($addressUsdt)) {
        $errors[] = "USDT address is required.";
    }
    if (empty($addressBtc)) {
        $errors[] = "BTC address is required.";
    }
    if (empty($addressEth)) {
        $errors[] = "ETH address is required.";
    }
    if (empty($addressBnb)) {
        $errors[] = "BNB address is required.";
    }

    if (empty($errors)) {
        // Check if the table already contains an entry
        $query = "SELECT id FROM wallet_addresses LIMIT 1";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            // Update existing record
            $updateQuery = "UPDATE wallet_addresses SET address_usdt = ?, address_btc = ?, address_eth = ?, address_bnb = ?, updated_at = CURRENT_TIMESTAMP";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param("ssss", $addressUsdt, $addressBtc, $addressEth, $addressBnb);

            if ($updateStmt->execute()) {
                echo "<p style='color:green;'>Wallet addresses updated successfully.</p>";
            } else {
                echo "<p style='color:red;'>Error updating wallet addresses: " . $conn->error . "</p>";
            }
        } else {
            // Insert new record
            $insertQuery = "INSERT INTO wallet_addresses (address_usdt, address_btc, address_eth, address_bnb) VALUES (?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->bind_param("ssss", $addressUsdt, $addressBtc, $addressEth, $addressBnb);

            if ($insertStmt->execute()) {
                echo "<p style='color:green;'>Wallet addresses added successfully.</p>";
            } else {
                echo "<p style='color:red;'>Error adding wallet addresses: " . $conn->error . "</p>";
            }
        }
    } else {
        // Output validation errors
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}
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
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
      <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php';">
        Back 
      </button>
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#walletModal">
        Update Wallet
      </button>
    </div>

    <div class="modal fade" id="walletModal" tabindex="-1" role="dialog" aria-labelledby="walletModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
        <form action="" method="POST" enctype="multipart/form-data" novalidate>
            <div class="modal-header">
              <h5 class="modal-title" id="walletModalLabel">Wallet Addresses</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="wallet-card" aria-label="USDT Wallet">
                <div class="wallet-icon">
                  <img src="../img/usd.jpeg" alt="USDT wallet icon" width="96" height="96" />
                </div>
                <input type="text" class="wallet-address" id="address-usdt" name="address_usdt" value="TXYZ1234USDTwalletADDRESSqwertyuiopasdfghjklzxcvb" />
              </div>

              <div class="wallet-card" aria-label="BTC Wallet">
                <div class="wallet-icon">
                  <img src="../img/bc.jpeg" alt="Bitcoin wallet icon" width="96" height="96" />
                </div>
                <input type="text" class="wallet-address" id="address-btc" name="address_btc" value="1BTCBitcoinWalletAddressExampleqwertyuiopasdfghjkl" />
              </div>

              <div class="wallet-card" aria-label="ETH Wallet">
                <div class="wallet-icon">
                  <img src="../img/eth.jpeg" alt="Ethereum wallet icon" width="96" height="96" />
                </div>
                <input type="text" class="wallet-address" id="address-eth" name="address_eth" value="0xETHwalletAddressExample123456789abcdef" />
              </div>

              <div class="wallet-card" aria-label="BNB Wallet">
                <div class="wallet-icon">
                  <img src="../img/bnb.jpeg" alt="Binance Coin wallet icon" width="96" height="96" />
                </div>
                <input type="text" class="wallet-address" id="address-bnb" name="address_bnb" value="bnb1BinanceWalletAddressExample1234567890abcde" />
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">OK</button>
            </div>
          </form>
        </div>
      </div>
    </div>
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

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
