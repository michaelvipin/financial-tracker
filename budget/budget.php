<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user = $_SESSION['user_id'];
$success_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['amount'])) {
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $month = mysqli_real_escape_string($conn, $_POST['month']); // Format: YYYY-MM

    // Check if budget for this category/month already exists to update or insert
    $sql = "INSERT INTO budgets (user_id, category, amount, month) 
            VALUES ('$user', '$category', '$amount', '$month')
            ON DUPLICATE KEY UPDATE amount = '$amount'";
    
    if ($conn->query($sql)) {
        $success_msg = "Budget set for $category!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Planning | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex">

    <?php include "../dashboard/sidebar.php"; ?>

    <main class="flex-1 p-8 flex flex-col items-center justify-center">

    <header class="flex justify-between items-center mb-8 w-full max-w-lg mx-auto">
    <div>
        <h1 class="text-2xl font-bold text-white">Budget Planner</h1>
    </div>
    <a href="budget_view.php" class="flex items-center text-sm font-semibold text-slate-400 hover:text-indigo-400 transition">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Past Budgets
    </a>
</header>
        
        <div class="fixed top-[10%] left-[20%] w-[40%] h-[40%] bg-indigo-900/10 rounded-full blur-[120px] -z-10"></div>

        <div class="w-full max-w-lg">
            <div class="glass p-8 rounded-2xl shadow-2xl">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="bg-indigo-500/20 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Budget Planner</h2>
                        <p class="text-slate-400 text-sm">Set limits to save more.</p>
                    </div>
                </div>

                <?php if($success_msg): ?>
                    <div class="bg-indigo-500/10 border border-indigo-500/50 text-indigo-400 text-sm p-3 rounded-lg mb-6 text-center">
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Category</label>
                        <select name="category" required
                            class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
                            <option value="Food">Food</option>
                            <option value="Travel">Travel</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Bills">Bills</option>
                            <option value="Entertainment">Entertainment</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Limit (₹)</label>
                            <input type="number" name="amount" placeholder="5000" required
                                class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">For Month</label>
                            <input type="month" name="month" value="<?php echo date('Y-m'); ?>" required
                                class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
                        </div>
                    </div>

                    <button class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition duration-300 shadow-lg shadow-indigo-900/20 mt-2">
                        Set Monthly Budget
                    </button>
                </form>
            </div>

            <div class="mt-6 p-4 border border-slate-800 rounded-xl bg-slate-900/30">
                <p class="text-xs text-slate-500 flex items-start">
                    <span class="mr-2">💡</span>
                    Setting a budget helps the system alert you in your <b>Reports</b> if your expenses cross these limits.
                </p>
            </div>
        </div>
    </main>

</body>
</html>