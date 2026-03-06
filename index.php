<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Tracker | Take Control of Your Wealth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #020617; }
        .glass-card { 
            background: rgba(30, 41, 59, 0.3); 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            backdrop-filter: blur(12px); 
        }
    </style>
</head>
<body class="text-slate-200">

    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute top-[-10%] right-[-10%] w-[50%] h-[50%] bg-blue-900/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-900/10 rounded-full blur-[120px]"></div>
    </div>

    <nav class="flex justify-between items-center px-8 py-6 max-w-7xl mx-auto">
        <div class="text-2xl font-800 tracking-tighter text-blue-500">Finance <b>Tracker</b></div>
        <div class="space-x-6 flex items-center">
            <a href="#features" class="hidden md:block text-slate-400 hover:text-white transition">Features</a>
            <a href="auth/login.php" class="font-semibold text-slate-400 hover:text-white transition">Log In</a>
            <a href="auth/register.php" class="bg-blue-600 text-white px-6 py-2.5 rounded-full font-semibold hover:bg-blue-500 transition shadow-lg shadow-blue-900/20">Get Started</a>
        </div>
    </nav>

    <header class="max-w-7xl mx-auto px-8 py-20 text-center">
        
        <h1 class="text-5xl md:text-7xl font-800 mt-8 mb-6 tracking-tight text-white">
            Stop wondering where <br> <span class="text-blue-500">your money went.</span>
        </h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
            The simplest way to track expenses, set budgets, and reach your financial goals without the headache of spreadsheets.
        </p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="auth/register.php" class="bg-white text-slate-950 px-8 py-4 rounded-xl text-lg font-bold hover:bg-slate-200 transition">
                Start Tracking Free
            </a>
            
        </div>
    </header>

    

    <section id="features" class="max-w-7xl mx-auto px-8 py-32">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="glass-card p-8 rounded-2xl hover:border-blue-500/50 transition-colors duration-300">
                <div class="bg-blue-600/20 w-12 h-12 flex items-center justify-center rounded-xl text-blue-400 text-xl font-bold mb-6">
                    1
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Instant Tracking</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Log your coffee, rent, or paycheck in two clicks. Categorization happens automatically with our smart engine.
                </p>
            </div>
            
            <div class="glass-card p-8 rounded-2xl hover:border-green-500/50 transition-colors duration-300">
                <div class="bg-green-600/20 w-12 h-12 flex items-center justify-center rounded-xl text-green-400 text-xl font-bold mb-6">
                    2
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Smart Budgets</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Set limits for dining out or shopping. We'll nudge you with smart notifications when you're getting close to the edge.
                </p>
            </div>

            <div class="glass-card p-8 rounded-2xl hover:border-purple-500/50 transition-colors duration-300">
                <div class="bg-purple-600/20 w-12 h-12 flex items-center justify-center rounded-xl text-purple-400 text-xl font-bold mb-6">
                    3
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Privacy First</h3>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Your financial data is encrypted and never sold to third parties. You are the user of our tool, not the product.
                </p>
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-800/50 py-12 text-center text-slate-500 text-sm">
        <p>&copy; <?php echo date("Y"); ?> Finance Tracker. Built for financial clarity.</p>
    </footer>

</body>
</html>