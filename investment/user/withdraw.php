<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <title>Withdrawal Request</title>
</head>
<body>
    <div class="container mt-5">
        <div class="card">
          <!-- Button -->
          <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php';">
            Back 
          </button>
            <div class="card-header bg-primary text-white">
                <h3>Submit Withdrawal Request</h3>
            </div>
            <div class="card-body">
                <form action="./withdrawal_request.php" method="POST">
                    <!-- Withdrawal Amount -->
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount to Withdraw</label>
                        <input
                            type="number"
                            class="form-control"
                            id="amount"
                            name="amount"
                            placeholder="Enter the amount"
                            required
                        />
                    </div>
                    <!-- Plan Selection -->
                    <div class="mb-3">
                        <label for="plan" class="form-label">Select Plan</label>
                        <select
                            class="form-select"
                            id="plan"
                            name="plan"
                            required
                        >
                            <option value="" disabled selected>Select your plan</option>
                            <option value="basic">Basic Plan</option>
                            <option value="advanced">Advanced Plan</option>
                            <option value="professional">Professional Plan</option>
                        </select>
                    </div>
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success w-100">
                        Submit Withdrawal Request
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
