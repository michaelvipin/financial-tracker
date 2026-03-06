<aside class="w-64 border-r border-slate-800 hidden md:flex flex-col p-6 space-y-8 h-screen sticky top-0">
    <div class="text-2xl font-bold tracking-tighter text-white">
        Finance <span class="text-blue-500">Tracker</span>
    </div>
    
    <nav class="flex-1 space-y-2">
        <a href="../dashboard/dashboard.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition">
            <span>Dashboard</span>
        </a>
        <a href="../income/add_income.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-emerald-500/10 hover:text-emerald-500 transition">
            <span>Add Income</span>
        </a>
        <a href="../expenses/add_expense.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-rose-500/10 hover:text-rose-500 transition">
            <span>Add Expense</span>
        </a>
        <a href="../budget/budget.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition">
            <span>Budget</span>
        </a>
        <a href="../goals/goals.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition">
            <span>Goals</span>
        </a>
        <a href="../reports/reports.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-800 transition">
            <span>Reports</span>
        </a>
    </nav>

    <div class="pt-6 border-t border-slate-800">
        <p class="text-xs text-slate-500 mb-4 px-3 uppercase tracking-widest">Account</p>
        <a href="../auth/logout.php" class="text-slate-400 hover:text-red-400 text-sm p-3 block transition">Logout</a>
    </div>
</aside>