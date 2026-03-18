<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal | Walpberry Consulting Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0062FF',
                        secondary: '#00C9A7',
                        dark: '#0F172A'
                    },
                    borderRadius: {
                        'button': '8px',
                        'md': '12px'
                    }
                }
            }
        }
    </script>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .glass-card:hover {
            background: rgba(0, 98, 255, 0.05);
            border-color: rgba(0, 98, 255, 0.2);
        }
    </style>
</head>

<body class="bg-dark text-slate-200 min-h-screen flex flex-col">

    <header class="sticky top-0 z-50 bg-dark/80 backdrop-blur-md border-b border-slate-800">
        <div class="container mx-auto px-6 h-20 flex justify-between items-center">
            <a href="https://wcsltd.com.ng" class="h-8 group">
                <img src="./logo.png" 
                     alt="logo" class="h-full">
            </a>
            
            <nav class="hidden md:block">
                <ul class="flex items-center gap-8">
                    <li><a href="#" class="text-sm font-medium text-primary hover:text-white transition-colors">Dashboard</a></li>
                    <li><a href="#" class="text-sm font-medium hover:text-primary transition-colors">Profile</a></li>
                    <li><a href="#" class="text-sm font-medium hover:text-primary transition-colors">Transactions</a></li>
                    <li><a href="#" class="text-sm font-medium hover:text-primary transition-colors">Support</a></li>
                    <li>
                        <a href="#" class="bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white px-4 py-2 rounded-button text-sm font-bold transition-all">
                            Logout <i class="ri-logout-box-r-line ml-1"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <button class="md:hidden text-2xl"><i class="ri-menu-4-line"></i></button>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12 flex-grow">
        <div class="mb-12">
            <h4 class="text-primary font-bold tracking-widest text-xs uppercase mb-2">Client Overview</h4>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-3">Welcome Back, User</h1>
            <p class="text-slate-400 max-w-2xl leading-relaxed">
                Seamlessly manage your engineering assets, view detailed financial history, and access technical support from your central dashboard.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <div class="glass-card p-8 rounded-md transition-all group cursor-pointer relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <i class="ri-wallet-3-line text-6xl text-primary"></i>
                </div>
                <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary transition-colors">
                    <i class="ri-wallet-3-fill text-primary text-xl group-hover:text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Wallet Balance</h3>
                <p class="text-slate-400 text-sm mb-4">Check your secure balance for product renewals and service credits.</p>
                <span class="text-primary font-bold text-xs uppercase tracking-tighter group-hover:underline">View Balance &rarr;</span>
            </div>

            <div class="glass-card p-8 rounded-md transition-all group cursor-pointer relative overflow-hidden">
                <div class="w-12 h-12 bg-secondary/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-secondary transition-colors">
                    <i class="ri-history-fill text-secondary text-xl group-hover:text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Payment History</h3>
                <p class="text-slate-400 text-sm mb-4">Access instant invoices and historical transaction records for auditing.</p>
                <span class="text-secondary font-bold text-xs uppercase tracking-tighter group-hover:underline">View Ledger &rarr;</span>
            </div>

            <div class="glass-card p-8 rounded-md transition-all group cursor-pointer relative overflow-hidden">
                <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary transition-colors">
                    <i class="ri-file-list-3-fill text-primary text-xl group-hover:text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Technical Documents</h3>
                <p class="text-slate-400 text-sm mb-4">Download receipts, license keys, and verification certificates.</p>
                <span class="text-primary font-bold text-xs uppercase tracking-tighter group-hover:underline">Browse Repository &rarr;</span>
            </div>

            <div class="glass-card p-8 rounded-md transition-all group cursor-pointer relative overflow-hidden">
                <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary transition-colors">
                    <i class="ri-user-settings-fill text-primary text-xl group-hover:text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Account Settings</h3>
                <p class="text-slate-400 text-sm mb-4">Update your organizational details and contact preferences.</p>
                <span class="text-primary font-bold text-xs uppercase tracking-tighter group-hover:underline">Modify Profile &rarr;</span>
            </div>

            <div class="glass-card p-8 rounded-md transition-all group cursor-pointer relative overflow-hidden">
                <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary transition-colors">
                    <i class="ri-shield-keyhole-fill text-primary text-xl group-hover:text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Security & Access</h3>
                <p class="text-slate-400 text-sm mb-4">Manage multi-factor authentication and login credentials.</p>
                <span class="text-primary font-bold text-xs uppercase tracking-tighter group-hover:underline">Secure Account &rarr;</span>
            </div>

            <div class="glass-card p-8 rounded-md transition-all group cursor-pointer relative overflow-hidden">
                <div class="w-12 h-12 bg-orange-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-orange-500 transition-colors">
                    <i class="ri-customer-service-2-fill text-orange-500 text-xl group-hover:text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Expert Helpdesk</h3>
                <p class="text-slate-400 text-sm mb-4">Report technical issues or open a ticket with our engineering team.</p>
                <span class="text-orange-500 font-bold text-xs uppercase tracking-tighter group-hover:underline">Open Ticket &rarr;</span>
            </div>

        </div>
    </main>

    <footer class="bg-dark border-t border-slate-800 py-8">
        <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-slate-500 text-xs">
            <p>© 2026 Walpberry Consulting Services — All Rights Reserved</p>
            <div class="flex gap-6 mt-4 md:mt-0 font-medium">
                <a href="https://wcsltd.com.ng" target="_blank" class="hover:text-primary transition-colors">Corporate Website</a>
                <a href="#" class="hover:text-primary transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-primary transition-colors">System Status</a>
            </div>
        </div>
    </footer>

</body>
</html>