<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// 1. DELETE GOAL
if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $conn->query("DELETE FROM savings_goals WHERE id=$id AND user_id=$user_id");
    header("Location: goals.php?msg=deleted");
    exit();
}

// 2. QUICK UPDATE (Add Funds)
if(isset($_POST['update_savings'])){
    $id = $_POST['goal_id'];
    $add_amount = $_POST['add_amount'];
    $conn->query("UPDATE savings_goals SET saved_amount = saved_amount + $add_amount WHERE id=$id AND user_id=$user_id");
    header("Location: goals.php?msg=updated");
    exit();
}

// 3. ADD NEW GOAL (Existing Logic)
if(isset($_POST['add_goal'])){
    $goal_name = mysqli_real_escape_string($conn, $_POST['goal_name']);
    $target = mysqli_real_escape_string($conn, $_POST['target_amount']);
    $saved = mysqli_real_escape_string($conn, $_POST['saved_amount']);
    $deadline = $_POST['deadline'];
    $conn->query("INSERT INTO savings_goals(user_id, goal_name, target_amount, saved_amount, deadline) VALUES('$user_id', '$goal_name', '$target', '$saved', '$deadline')");
    header("Location: goals.php?msg=added");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Goals | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .glass { background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-slate-200 min-h-screen flex">

    <?php include "../dashboard/sidebar.php"; ?>

    <main class="flex-1 p-8">
        <header class="mb-10 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-white">Savings Goals</h1>
            <?php if(isset($_GET['msg'])): ?>
                <span class="text-blue-400 text-sm italic bg-blue-500/10 px-4 py-2 rounded-lg animate-pulse">Action successful!</span>
            <?php endif; ?>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="glass p-6 rounded-2xl sticky top-8">
                    <h2 class="text-xl font-bold text-white mb-6">New Goal</h2>
                    <form method="POST" class="space-y-4">
                        <input type="text" name="goal_name" placeholder="Goal Name" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <input type="number" name="target_amount" placeholder="Target Amount" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <input type="number" name="saved_amount" placeholder="Already Saved" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <input type="date" name="deadline" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                        <button name="add_goal" class="w-full bg-blue-600 hover:bg-blue-500 py-3 rounded-xl font-bold">Create Goal</button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <?php
                $result = $conn->query("SELECT * FROM savings_goals WHERE user_id=$user_id ORDER BY deadline ASC");
                while($row = $result->fetch_assoc()):
                    $progress = ($row['saved_amount'] / $row['target_amount']) * 100;
                ?>
                <div class="glass p-6 rounded-2xl relative group">
                    <a href="goals.php?delete=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this goal?')"
                       class="absolute top-4 right-4 text-slate-600 hover:text-red-500 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </a>

                    <div class="flex justify-between items-start pr-8">
                        <div>
                            <h3 class="text-xl font-bold text-white"><?php echo $row['goal_name']; ?></h3>
                            <p class="text-slate-500 text-xs">Target: ₹<?php echo number_format($row['target_amount']); ?></p>
                        </div>
                        <div class="text-right">
                            <span class="text-lg font-bold text-blue-400">₹<?php echo number_format($row['saved_amount']); ?></span>
                        </div>
                    </div>

                    <div class="w-full h-3 bg-slate-800 rounded-full mt-4 overflow-hidden">
                        <div class="bg-blue-500 h-full transition-all duration-1000" style="width: <?php echo min($progress, 100); ?>%"></div>
                    </div>

                    <form method="POST" class="mt-6 flex items-center space-x-3 bg-slate-900/50 p-2 rounded-xl border border-slate-800">
                        <input type="hidden" name="goal_id" value="<?php echo $row['id']; ?>">
                        <input type="number" name="add_amount" placeholder="Add Amount (₹)" required
                               class="flex-1 bg-transparent border-none text-sm text-white focus:ring-0">
                        <button name="update_savings" class="bg-blue-600/20 text-blue-400 px-4 py-2 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition">
                            Add Funds
                        </button>
                    </form>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>
</body>
</html>