<script>
        // Mobile Menu Toggle
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const icon = menuBtn.querySelector('i');
            icon.classList.toggle('ri-menu-3-line');
            icon.classList.toggle('ri-close-line');
        });

        // Simple Form Submission Handler
        const contactForm = document.querySelector('form');
        if(contactForm) {
            contactForm.addEventListener('submit', (e) => {
                // Your current logic
                console.log('Submission captured');
            });
        }
    </script>