<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Recreation</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    .dark-card {
      background-color: #1a1a1a;
      color: #fff;
      border-radius: 8px;
      padding: 20px;
      transition: transform 0.3s;
    }

    .dark-card:hover {
      transform: scale(1.02);
    }

    .dark-blue-btn {
      background-color: #00274d;
      color: white;
      border: none;
    }

    .dark-blue-btn:hover {
      background-color: #004080;
    }

    .metric-value {
      font-size: 1.5rem;
      font-weight: bold;
    }

    .metric-percentage {
      color: #00ff00;
    }

    .pie-chart {
      width: 100px;
      height: 100px;
    }

    .text-muted {
      font-size: 1.2rem;
      opacity: 0.9;
    }

    .shining {
      animation: shine 1s infinite alternate;
    }

    @keyframes shine {
      from {
        opacity: 1;
      }
      to {
        opacity: 0.5;
      }
    }
  </style>
</head>
<body class="bg-dark text-white">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="dark-card">
          <h5>Total Balance</h5>
          <h2 id="wallet-balance">2000.00 <span class="text-secondary">USD</span></h2>
          <p id="small-balance" class="text-muted">≈ $2000.00</p>

          <div class="d-flex justify-content-between align-items-center">
            <div>
              <p class="mb-0">Today's PNL</p>
              <h5 class="metric-value">
                <span id="pnl-value" class="metric-percentage">+$1000.23</span>
                <span id="pnl-percentage" class="metric-percentage">(0.23%)</span>
              </h5>
            </div>
            <div class="pie-chart bg-primary rounded-circle"></div>
          </div>

          <table class="table table-borderless text-white mt-4">
            <tbody>
              <tr>
                <td>Spot</td>
                <td>0.22330000 BTC</td>
                <td>60.00%</td>
              </tr>
              <tr>
                <td>USDⓈ-M</td>
                <td>1.22330000 BTC</td>
                <td>30.00%</td>
              </tr>
              <tr>
                <td>COIN-M</td>
                <td>0.00000000 BTC</td>
                <td>10.00%</td>
              </tr>
              <tr>
                <td>Arbitrage</td>
                <td>0.00000000 BTC</td>
                <td>10.00%</td>
              </tr>
            </tbody>
          </table>

          <button class="btn dark-blue-btn w-100">Overview</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    let balance = 2000;

    // Update balance every 24 hours
    setInterval(() => {
      const increment = Math.floor(Math.random() * (600 - 500 + 1)) + 500; // Random between 500 and 600
      balance += increment;
      document.getElementById('wallet-balance').innerText = balance.toFixed(2);
      document.getElementById('small-balance').innerText = `≈ $${balance.toFixed(2)}`;
    }, 24 * 60 * 60 * 1000); // 24 hours in milliseconds

    // PNL Fluctuation
    setInterval(() => {
      const pnlValue = Math.random() > 0.5 ? `+${(Math.random() * 1000).toFixed(2)}` : `-${(Math.random() * 1000).toFixed(2)}`;
      const pnlPercentage = Math.random() > 0.5 ? `(${(Math.random() * 5).toFixed(2)}%)` : `(-${(Math.random() * 5).toFixed(2)}%)`;

      const pnlColor = pnlValue.startsWith('+') ? '#00ff00' : '#ff0000';

      const pnlValueElement = document.getElementById('pnl-value');
      const pnlPercentageElement = document.getElementById('pnl-percentage');

      pnlValueElement.innerText = pnlValue;
      pnlPercentageElement.innerText = pnlPercentage;

      pnlValueElement.style.color = pnlColor;
      pnlPercentageElement.style.color = pnlColor;

      pnlValueElement.classList.add('shining');
      pnlPercentageElement.classList.add('shining');

      setTimeout(() => {
        pnlValueElement.classList.remove('shining');
        pnlPercentageElement.classList.remove('shining');
      }, 1000);
    }, 5000); // Update every 5 seconds
  </script>
</body>
</html>
