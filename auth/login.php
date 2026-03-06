<?php
session_start();
include "../config/db.php";

$error = "";
$success = isset($_GET['msg']) && $_GET['msg'] == 'registered' ? "Registration successful! Please login." : "";

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name']; // Useful for the dashboard greeting
        header("Location: ../dashboard/dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Finance Tracker </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 min-h-screen flex items-center justify-center p-4">

    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-900/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-900/20 rounded-full blur-[120px]"></div>
    </div>

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tighter text-white">Finance <span class="text-blue-500">Tracker</span></h1>
            <p class="text-slate-400 mt-2 text-sm">Welcome back. Your portfolio awaits.</p>
        </div>

        <div class="glass p-8 rounded-2xl border border-slate-700 shadow-2xl">
            <h2 class="text-xl font-semibold mb-6 text-white">Sign In</h2>

            <?php if($success): ?>
                <div class="bg-green-500/10 border border-green-500/50 text-green-400 text-sm p-3 rounded-lg mb-4 text-center">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="bg-red-500/10 border border-red-500/50 text-red-500 text-sm p-3 rounded-lg mb-4 text-center">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="name@company.com" required
                        class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition duration-200">
                </div>

                <div>
                    
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition duration-200">
                </div>

                <button name="login" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-lg transition duration-300 shadow-lg shadow-blue-900/20 mt-2">
                    Access Dashboard
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-700 text-center">
                <p class="text-slate-400 text-sm">
                    New to Finance Tracker? 
                    <a href="register.php" class="text-blue-400 hover:text-blue-300 font-semibold ml-1">Create Account</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>