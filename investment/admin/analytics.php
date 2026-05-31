<?php
include '../inc/db.php';

// Fetch user registration frequency
$sql = "SELECT DATE(created_at) as reg_date, COUNT(*) as count 
        FROM users
        GROUP BY reg_date 
        ORDER BY reg_date DESC";
$result = mysqli_query($conn, $sql);

$dates = [];
$counts = [];

while ($row = mysqli_fetch_assoc($result)) {
    $dates[] = $row['reg_date'];
    $counts[] = $row['count'];
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="container mt-5">

            <!-- Back Button -->
            <button type="button" class="btn btn-secondary mb-4 d-flex align-items-center" onclick="window.location.href='index.php';">
            <i class="bi bi-arrow-left me-2"></i> Back 
        </button>
        <h2 class="text-center mb-4">User  Registration Frequency</h2>
        <canvas id="registrationChart"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('registrationChart').getContext('2d');
        const registrationChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Number of Registrations',
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>
