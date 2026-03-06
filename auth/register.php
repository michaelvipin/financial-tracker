<?php
include "../config/db.php";

$error = "";

if(isset($_POST['register'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Basic check for existing user
    $checkEmail = $conn->query("SELECT id FROM users WHERE email='$email'");
    
    if($checkEmail->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$password')";
        if($conn->query($sql)) {
            header("Location: login.php?msg=registered");
            exit();
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Finance Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 min-h-screen flex items-center justify-center p-4">

    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-900/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-900/20 rounded-full blur-[120px]"></div>
    </div>

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-tighter text-white">CENT<span class="text-blue-500">WISE</span></h1>
            <p class="text-slate-400 mt-2 text-sm">Join thousands managing their wealth smarter.</p>
        </div>

        <div class="glass p-8 rounded-2xl border border-slate-700 shadow-2xl">
            <h2 class="text-xl font-semibold mb-6 text-white">Create Account</h2>

            <?php if($error): ?>
                <div class="bg-red-500/10 border border-red-500/50 text-red-500 text-sm p-3 rounded-lg mb-4 text-center">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" name="name" placeholder="John Doe" required
                        class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition duration-200">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="name@company.com" required
                        class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition duration-200">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition duration-200">
                </div>

                <button name="register" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 rounded-lg transition duration-300 shadow-lg shadow-blue-900/20 mt-2">
                    Create Free Account
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-700 text-center">
                <p class="text-slate-400 text-sm">
                    Already have an account? 
                    <a href="login.php" class="text-blue-400 hover:text-blue-300 font-semibold ml-1">Log In</a>
                </p>
            </div>
        </div>
        
        <p class="text-center text-slate-500 text-xs mt-8">
            &copy; <?php echo date("Y"); ?> Finance Tracker. Secure & Encrypted.
        </p>
    </div>

</body>
</html>