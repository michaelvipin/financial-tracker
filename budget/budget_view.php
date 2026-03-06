<?php
session_start();
include "../config/db.php";
if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }

$user = $_SESSION['user_id'];
$current_month = date('Y-m');

// Fetch Budgets vs Actual Spending
$sql = "SELECT b.category, b.amount as budget_limit, 
        (SELECT SUM(e.amount) 
         FROM expenses e 
         WHERE e.category = b.category 
         AND e.user_id = b.user_id 
         AND DATE_FORMAT(e.date, '%Y-%m') = '$current_month') as spent
        FROM budgets b 
        WHERE b.user_id = $user 
        AND b.month = '$current_month'";

$budgets = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Budgets | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-200 flex">
    <?php include "../dashboard/sidebar.php"; ?>

    <main class="flex-1 p-8">
        <h1 class="text-3xl font-bold text-white mb-2">Monthly Budgets</h1>
        <p class="text-slate-400 mb-8">Tracking for <?php echo date('F Y'); ?></p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php while($row = $budgets->fetch_assoc()): 
                $spent = $row['spent'] ?? 0;
                $percent = ($spent / $row['budget_limit']) * 100;
                $color = $percent > 90 ? 'bg-rose-500' : ($percent > 70 ? 'bg-amber-500' : 'bg-indigo-500');
            ?>
            <div class="bg-slate-800/40 p-6 rounded-2xl border border-slate-700 backdrop-blur-md">
                <div class="flex justify-between mb-2">
                    <span class="font-semibold text-lg"><?php echo $row['category']; ?></span>
                    <span class="text-slate-400">₹<?php echo number_format($spent); ?> / ₹<?php echo number_format($row['budget_limit']); ?></span>
                </div>
                <div class="w-full bg-slate-700 h-3 rounded-full overflow-hidden">
                    <div class="<?php echo $color; ?> h-full transition-all duration-500" style="width: <?php echo min($percent, 100); ?>%"></div>
                </div>
                <p class="text-xs mt-3 text-slate-500"><?php echo round($percent); ?>% of budget used</p>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>