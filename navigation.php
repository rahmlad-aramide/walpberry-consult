<header class="fixed w-full z-50 glass-nav">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="index.php" class="h-10">
                    <img src="./logo.png" alt="Walpberry Logo" class="h-full">
                </a>

                <div class="hidden lg:flex items-center space-x-8">
                    <a href="services.php" class="font-medium hover:text-primary transition-colors">Services</a>
                    <a href="products.php" class="font-medium hover:text-primary transition-colors">Products</a>
                    <a href="about.php" class="font-medium hover:text-primary transition-colors">About</a>
                    <a href="contact.php" class="font-medium hover:text-primary transition-colors">Contact</a>
                    <a href="portal.php" class="px-5 py-2 border border-primary/20 rounded-button hover:bg-primary/5 transition-all">Client Portal</a>
                    <a href="contact.php" class="bg-primary text-white px-6 py-2 rounded-button hover:shadow-lg hover:shadow-primary/30 transition-all">Get a Quote</a>
                </div>

                <button id="menu-btn" class="lg:hidden text-2xl focus:outline-none">
                    <i class="ri-menu-3-line"></i>
                </button>
            </div>

            <div id="mobile-menu" class="hidden lg:hidden flex flex-col space-y-4 pt-6 pb-4 border-t mt-4">
                <a href="services.php" class="text-lg">Services</a>
                <a href="products.php" class="text-lg">Products</a>
                <a href="about.php" class="text-lg">About</a>
                <a href="contact.php" class="text-lg">Contact</a>
                <a href="portal.php" class="text-lg text-primary">Client Portal</a>
            </div>
        </nav>
    </header>