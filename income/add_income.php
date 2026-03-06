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
    $source = mysqli_real_escape_string($conn, $_POST['source']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $date = $_POST['date'];

    $sql = "INSERT INTO income(user_id, source, amount, date) VALUES('$user', '$source', '$amount', '$date')";
    
    if($conn->query($sql)){
        $success_msg = "Income added successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Income | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 min-h-screen flex">

    <?php include "../dashboard/sidebar.php"; ?>

    <main class="flex-1 p-8 flex flex-col items-center justify-center">
        <div class="w-full max-w-md bg-slate-800/40 p-8 rounded-2xl border border-slate-700 backdrop-blur-md shadow-2xl">
            <h2 class="text-2xl font-bold mb-6 text-emerald-400">Add Income</h2>
            
            <form method="POST" class="space-y-4">
                <input type="text" name="source" placeholder="Source" class="w-full bg-slate-900 border border-slate-700 p-3 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                <input type="number" name="amount" placeholder="Amount" class="w-full bg-slate-900 border border-slate-700 p-3 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                <input type="date" name="date" class="w-full bg-slate-900 border border-slate-700 p-3 rounded-lg focus:ring-2 focus:ring-emerald-500 outline-none">
                <button name="add" class="w-full bg-emerald-600 hover:bg-emerald-500 py-3 rounded-lg font-bold transition">Save Income</button>
            </form>
        </div>
    </main>
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-[20%] right-[10%] w-[30%] h-[30%] bg-emerald-900/20 rounded-full blur-[100px]"></div>
    </div>

    
</body>
</html>