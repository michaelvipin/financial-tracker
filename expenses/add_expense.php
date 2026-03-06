<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user = $_SESSION['user_id'];
$success_msg = "";

if(isset($_POST['add'])){
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $date = $_POST['date'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO expenses(user_id, category, amount, date, description) 
            VALUES('$user', '$category', '$amount', '$date', '$description')";
    
    if($conn->query($sql)){
        $success_msg = "Expense recorded successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Expense | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
        select option { background: #1e293b; color: white; }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex">

    <?php include "../dashboard/sidebar.php"; ?>

    <main class="flex-1 p-8 flex flex-col items-center justify-center">
        
        <div class="fixed top-[20%] right-[10%] w-[30%] h-[30%] bg-rose-900/10 rounded-full blur-[100px] -z-10"></div>

        <div class="w-full max-w-lg">
            <div class="glass p-8 rounded-2xl shadow-2xl">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="bg-rose-500/20 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Add Expense</h2>
                </div>

                <?php if($success_msg): ?>
                    <div class="bg-rose-500/10 border border-rose-500/50 text-rose-400 text-sm p-3 rounded-lg mb-6 text-center italic">
                        <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-1">
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Category</label>
                        <select name="category" required
                            class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-rose-500/50 focus:border-rose-500 transition appearance-none">
                            <option value="Food">Food</option>
                            <option value="Travel">Travel</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Bills">Bills</option>
                            <option value="Entertainment">Entertainment</option>
                        </select>
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Amount (₹)</label>
                        <input type="number" name="amount" step="0.01" placeholder="0.00" required
                            class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-rose-500/50 focus:border-rose-500 transition">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Transaction Date</label>
                        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required
                            class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-rose-500/50 focus:border-rose-500 transition">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-2">Description / Note</label>
                        <textarea name="description" rows="3" placeholder="Where did it go?..."
                            class="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-rose-500/50 focus:border-rose-500 transition"></textarea>
                    </div>

                    <button name="add" class="md:col-span-2 w-full bg-rose-600 hover:bg-rose-500 text-white font-bold py-3 rounded-xl transition duration-300 shadow-lg shadow-rose-900/20 mt-2">
                        Record Expense
                    </button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>