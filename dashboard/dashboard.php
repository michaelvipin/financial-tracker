<?php
session_start();
include "../config/db.php";

$user = intval($_SESSION['user_id']);

$transactions = $conn->query("
SELECT id, source AS title, amount, date, 'income' AS type
FROM income
WHERE user_id = $user

UNION ALL

SELECT id, category AS title, amount, date, 'expense' AS type
FROM expenses
WHERE user_id = $user

ORDER BY date DESC, id DESC
LIMIT 5
");

// Redirect if not logged in - Consolidated check
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../auth/login.php"); 
    exit(); 
}

$user = $_SESSION['user_id'];

// Fetch Totals (with fallback to 0 if null)
$income_res = $conn->query("SELECT SUM(amount) as total FROM income WHERE user_id=$user")->fetch_assoc();
$income = $income_res['total'] ?? 0;

$expense_res = $conn->query("SELECT SUM(amount) as total FROM expenses WHERE user_id=$user")->fetch_assoc();
$expense = $expense_res['total'] ?? 0;

$balance = $income - $expense;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .glass-card { background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px); }
        .sidebar-link:hover { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 min-h-screen flex overflow-hidden">

    <aside class="w-64 border-r border-slate-800 hidden md:flex flex-col p-6 space-y-8 h-screen">
        <div class="text-2xl font-bold tracking-tighter text-white">Finance <span class="text-blue-500">Tracker</span></div>
        
        <nav class="flex-1 space-y-2">
            <a href="dashboard.php" class="flex items-center space-x-3 p-3 rounded-xl bg-blue-600/10 text-blue-500 font-semibold">
                <span>Dashboard</span>
            </a>
            <a href="../income/add_income.php" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl transition">
                <span>Add Income</span>
            </a>
            <a href="../expenses/add_expense.php" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl transition">
                <span>Add Expense</span>
            </a>
            <a href="../budget/budget.php" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl transition">
                <span>Budget</span>
            </a>
            <a href="../goals/goals.php" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl transition">
                <span>Savings Goals</span>
            </a>
            <a href="../reports/reports.php" class="sidebar-link flex items-center space-x-3 p-3 rounded-xl transition">
                <span>Reports</span>
            </a>
        </nav>

        <a href="../auth/logout.php" class="text-slate-500 hover:text-red-400 text-sm p-3 transition mt-auto">Logout</a>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto h-screen">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-white">Financial Overview</h1>
                <p class="text-slate-400 text-sm">Welcome back, track your prosperity.</p>
            </div>
            <div class="flex space-x-3">
                <a href="../income/add_income.php" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-lg shadow-blue-900/20">
                    + Income
                </a>
                <a href="../expenses/add_expense.php" class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    - Expense
                </a>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="glass-card p-6 rounded-2xl">
                <p class="text-slate-400 text-xs uppercase tracking-widest font-semibold mb-2">Total Balance</p>
                <h2 class="text-4xl font-bold text-white">₹ <?php echo number_format($balance, 2); ?></h2>
                <div class="mt-4 h-1 w-full bg-slate-700 rounded-full overflow-hidden">
                    <?php 
                        $percent = ($income > 0) ? min(($balance / $income) * 100, 100) : 0; 
                    ?>
                    <div class="bg-blue-500 h-full transition-all duration-500" style="width: <?php echo $percent; ?>%"></div> 
                </div>
            </div>

            <div class="glass-card p-6 rounded-2xl">
                <p class="text-slate-400 text-xs uppercase tracking-widest font-semibold mb-2">Monthly Income</p>
                <h2 class="text-4xl font-bold text-emerald-400">₹ <?php echo number_format($income, 2); ?></h2>
            </div>

            <div class="glass-card p-6 rounded-2xl">
                <p class="text-slate-400 text-xs uppercase tracking-widest font-semibold mb-2">Total Expenses</p>
                <h2 class="text-4xl font-bold text-rose-400">₹ <?php echo number_format($expense, 2); ?></h2>
                <p class="text-slate-500 text-xs mt-2">
                    <?php echo $income > 0 ? round(($expense/$income)*100) : 0; ?>% of income spent
                </p>
            </div>
        </div>

        <div class="glass-card rounded-2xl overflow-hidden">
           <div class="divide-y divide-slate-800">

<?php if($transactions->num_rows > 0): ?>

<?php while($row = $transactions->fetch_assoc()): ?>

<div class="flex justify-between items-center p-4">
    
    <div>
        <p class="font-semibold text-white"><?php echo $row['title']; ?></p>
        <p class="text-xs text-slate-500"><?php echo $row['date']; ?></p>
    </div>

    <?php if($row['type'] == 'income'): ?>
        <span class="text-emerald-400 font-semibold">
            + ₹<?php echo number_format($row['amount'],2); ?>
        </span>
    <?php else: ?>
        <span class="text-rose-400 font-semibold">
            - ₹<?php echo number_format($row['amount'],2); ?>
        </span>
    <?php endif; ?>

</div>

<?php endwhile; ?>

<?php else: ?>



<?php endif; ?>


    </main>

</body>
</html>