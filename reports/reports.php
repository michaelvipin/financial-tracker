<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user = $_SESSION['user_id'];

// 1. Fetch Expense Data for Chart
$chartQuery = $conn->query("SELECT category, SUM(amount) as total FROM expenses WHERE user_id=$user GROUP BY category");

$labels = [];
$amounts = [];

while($row = $chartQuery->fetch_assoc()){
    $labels[] = $row['category'];
    $amounts[] = $row['total'];
}

// Convert PHP arrays to JSON for JavaScript
$jsLabels = json_encode($labels);
$jsAmounts = json_encode($amounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .glass { background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex">

    <?php include "../dashboard/sidebar.php"; ?>

    <main class="flex-1 p-8">
        <header class="mb-10">
            <h1 class="text-3xl font-bold text-white">Expense Analytics</h1>
            <p class="text-slate-400">Visualizing your spending habits across categories.</p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 glass p-8 rounded-3xl shadow-2xl flex flex-col items-center">
                <h3 class="text-xl font-semibold mb-6 self-start">Spending Breakdown</h3>
                <div class="w-full max-w-md h-[400px]">
                    <canvas id="chart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-4">
                <h3 class="text-xl font-semibold mb-4">Categories</h3>
                <?php 
                // Re-fetch or loop through arrays for a simple list view
                if(empty($labels)) {
                    echo "<p class='text-slate-500 italic'>No data recorded yet.</p>";
                } else {
                    foreach($labels as $index => $label): ?>
                    <div class="glass p-4 rounded-xl flex justify-between items-center">
                        <span class="text-slate-300 font-medium"><?php echo $label; ?></span>
                        <span class="text-white font-bold">₹ <?php echo number_format($amounts[$index], 2); ?></span>
                    </div>
                <?php endforeach; } ?>
            </div>
        </div>
    </main>

    <script>
    const ctx = document.getElementById('chart').getContext('2d');
    
    // Pass PHP data to JS
    const categoryLabels = <?php echo $jsLabels; ?>;
    const categoryData = <?php echo $jsAmounts; ?>;

    new Chart(ctx, {
        type: 'doughnut', // Changed to doughnut for a more modern look
        data: {
            labels: categoryLabels,
            datasets: [{
                data: categoryData,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',  // Blue
                    'rgba(16, 185, 129, 0.8)',  // Emerald
                    'rgba(244, 63, 94, 0.8)',   // Rose
                    'rgba(139, 92, 246, 0.8)',  // Violet
                    'rgba(245, 158, 11, 0.8)'   // Amber
                ],
                borderColor: '#1e293b',
                borderWidth: 2,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#94a3b8',
                        padding: 20,
                        font: { size: 14 }
                    }
                }
            }
        }
    });
    </script>
</body>
</html>