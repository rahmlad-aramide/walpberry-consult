<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Walpberry Consulting Services Limited</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
<script>
tailwind.config = {
theme: {
extend: {
colors: {
primary: '#0062FF',
secondary: '#00C9A7'
},
borderRadius: {
'none': '0px',
'sm': '4px',
DEFAULT: '8px',
'md': '12px',
'lg': '16px',
'xl': '20px',
'2xl': '24px',
'3xl': '32px',
'full': '9999px',
'button': '8px'
}
}
}
}
</script>
<style>
:where([class^="ri-"])::before { content: "\f3c2"; }
.hero-section {
background-image: url('https://public.readdy.ai/ai/img_res/0c40054014fcc6a02f828ddf5b36384b.jpg');
background-size: cover;
background-position: center;
}
.service-card:hover {
transform: translateY(-5px);
transition: all 0.3s ease;
}
</style>
</head>
<body class="bg-white font-['Inter']">
<header class="fixed w-full bg-white/90 backdrop-blur-sm z-50 shadow-sm">
<meta name="description" content="Walpberry Consulting Services provides digital solutions including ERP, ECM, SaaS platforms, software development, cloud services and training for businesses in Africa.">
<meta name="keywords" content="software development, ECM, ERP, business solutions, cloud services, Nigeria IT consulting">
<meta name="author" content="Walpberry Consulting Services Limited">
<meta property="og:title" content="Walpberry Consulting Services Limited">
<meta property="og:description" content="Transforming businesses through technology innovation">
<meta property="og:image" content="IMAGE URL">
<meta property="og:type" content="website">
<nav class="container mx-auto px-6 py-4">
<div class="flex items-center justify-between">
<div class="flex items-center">
<a href="#" class="h-8"><img src="https://static.readdy.ai/image/82c6820a3347ae2b6ddf9b25c3ea6456/464d23c3d19158d3ed914a085702dd30.png" alt="logo" class="h-full"></a>
</div>
<div class="hidden md:flex items-center justify-center space-x-1 md:space-x-8">
<a href="services.php" class="text-gray-700 text-[12px] md:text-[16px] hover:text-primary">Services</a>
<a href="products.php" class="text-gray-700 text-[12px] md:text-[16px] hover:text-primary">Products</a>
<a href="about.php" class="text-gray-700 text-[12px] md:text-[16px]  hover:text-primary">About</a>
<a href="contact.php" class="text-gray-700 text-[12px] md:text-[16px] hover:text-primary">Contact</a>
<a href="portal.php" class="text-gray-700 text-[12px] md:text-[16px] hover:text-primary">Client Portal</a>
<a href="contact.php" class="flex self-center w-fit bg-primary text-white text-[12px] md:text-[16px] px-1 md:px-6 py-1 md:py-2 !rounded-button hover:bg-primary/90 cursor-pointer">Get a Quote</a>
</div>
<button class="md:hidden w-10 h-10 flex items-center justify-center">
<i class="ri-menu-line text-2xl"></i>
<!-- Navigation Menu -->
      <nav class="hidden md:flex items-center gap-8">
        <a href="services.php" class="hover:text-primary">Services</a>
        <a href="products.php" class="hover:text-primary">Products</a>
        <a href="about.php" class="hover:text-primary">About</a>
        <a href="contact.php" class="hover:text-primary">Contact</a>
        <a href="portal.php" class="hover:text-primary">Client Portal</a>
        <a href="contact.php" class="btn-primary">Get a Quote</a>
      </nav>

      <!-- Mobile Toggle -->
      <button id="mobile-toggle" class="md:hidden w-10 h-10 flex items-center justify-center">
        <i class="ri-menu-line text-2xl"></i>
      </button>
    </div>

    <!-- Mobile Dropdown -->
    <div id="mobile-menu" class="hidden bg-white py-4 space-y-4 text-center md:hidden shadow-lg">
      <a href="services.php" class="block hover:text-primary">Services</a>
      <a href="products.php" class="block hover:text-primary">Products</a>
      <a href="about.php" class="block hover:text-primary">About</a>
      <a href="contact.php" class="block hover:text-primary">Contact</a>
      <a href="portal.php" class="block hover:text-primary">Client Portal</a>
      <a href="contact.php" class="btn-primary text-center mx-auto block w-max">Get a Quote</a>
    </div>
</button>
</div>
</nav>
</header>
<main>
<section class="hero-section min-h-screen flex items-center pt-16">
<div class="container mx-auto px-6">
<div class="max-w-2xl bg-white/90 backdrop-blur-sm p-12 rounded-lg">
<h1 class="text-5xl font-bold text-gray-900 mb-6">Transform Your Business with Digital Innovation</h1>
<p class="text-xl text-gray-700 mb-8">Empowering businesses through cutting-edge technology solutions and expert consulting services.</p>
<div class="flex space-x-4">
<a href="#contact" class="bg-primary text-white px-6 py-2 !rounded-button hover:bg-primary/90 cursor-pointer">Get Started</a>
   <a href="#products" class="bg-primary text-white px-6 py-2 !rounded-button hover:bg-primary/90 cursor-pointer">Learn More</a>

</div>
</div>
</div>
</section>
<section id="services" class="py-20 bg-gray-50">
<div class="container mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-4">Our Services</h2>
<p class="text-xl text-gray-600">Comprehensive solutions tailored to your business needs</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<div class="service-card bg-white p-8 rounded-lg shadow-sm hover:shadow-lg cursor-pointer">
<div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
<i class="ri-code-line text-primary text-3xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Website Development</h3>
<p class="text-gray-600">Custom-built websites that drive results and enhance your digital presence.</p>
</div>
<div class="service-card bg-white p-8 rounded-lg shadow-sm hover:shadow-lg cursor-pointer">
<div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
<i class="ri-cloud-line text-primary text-3xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Cloud Services</h3>
<p class="text-gray-600">Scalable cloud solutions for modern business infrastructure needs.</p>
</div>
<div class="service-card bg-white p-8 rounded-lg shadow-sm hover:shadow-lg cursor-pointer">
<div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
<i class="ri-smartphone-line text-primary text-3xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Mobile Development</h3>
<p class="text-gray-600">Native and cross-platform mobile applications for iOS and Android.</p>
</div>
<div class="service-card bg-white p-8 rounded-lg shadow-sm hover:shadow-lg cursor-pointer">
<div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
<i class="ri-database-2-line text-primary text-3xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Data Analytics</h3>
<p class="text-gray-600">Transform your data into actionable insights with advanced analytics.</p>
</div>
<div class="service-card bg-white p-8 rounded-lg shadow-sm hover:shadow-lg cursor-pointer">
<div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
<i class="ri-customer-service-2-line text-primary text-3xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Training and Support Services</h3>
<p class="text-gray-600">User training for EDMS, ECM, and ERP systems,technical support and Documentation and helpdesk services.</p>
</div>
<div class="service-card bg-white p-8 rounded-lg shadow-sm hover:shadow-lg cursor-pointer">
<div class="w-16 h-16 bg-primary/10 rounded-lg flex items-center justify-center mb-6">
<i class="ri-shield-line text-primary text-3xl"></i>
</div>
<h3 class="text-xl font-semibold text-gray-900 mb-4">Security Solutions</h3>
<p class="text-gray-600">Comprehensive security systems and surveillance solutions.</p>
</div>
</div>
</div>
</section>
<section id="products" class="py-20 bg-gray-50">
<div class="container mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-4">Our Products</h2>
<p class="text-xl text-gray-600">Innovative solutions designed for modern businesses</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/8b550cad8c53f4fc562ca9b70db264a9.jpg" alt="E-commerce Platform" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">E-commerce Platform</h3>
<p class="text-gray-600 mb-4">A comprehensive solution for online businesses with integrated payment gateways and inventory management.</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Starting at $1,400/yr</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/43611587787cab12483be247f8debb62.jpg" alt="Loan Platform" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Loan Platform/ Banking Applications </h3>
<p class="text-gray-600 mb-4">Seamless lending platform with budpay, etransact and remita integration for web and mobile.</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Starting at $1,400/yr</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/ddabb6fc77ca1a29f4643d8c4610d02a.jpg" alt="Logic Invoice" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Logic Invoice</h3>
<p class="text-gray-600 mb-4">Smart invoicing solution with automated billing, payment tracking and financial reporting.</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Starting at $100/mo</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/574585a8d8985f0c6c232eed9d6c47e4.jpg" alt="School Management" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">School Management</h3>
<p class="text-gray-600 mb-4">All-in-one platform for educational institutions with attendance, grades and resource management.</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Starting at $1,400/yr</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/9d359bf884aa5ef6e77109b05c5b936b.jpg" alt="Enterprise Content Management (ECM)" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Enterprise Content Management (ECM)</h3>
<p class="text-gray-600 mb-4">Implementation and support for Laserfiche ECM solutions,Tailored ECM setups for public and private sector organizations</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Starting at $150/mo</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/e7a06c2e3008971343571f6dfbbf0206.jpg" alt="ERP & ECM" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">ERP & ECM</h3>
<p class="text-gray-600 mb-4">Deployment and customization of ERP platforms,Integration of ERP with EDMS/ECM for unified business management and Industry-specific ERP modules (Finance, HR, Supply Chain, etc.)</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Starting at $599/mo</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/6ec008417ae50889e6377cb5ba6df295.jpg" alt="Project Management" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Project Management</h3>
<p class="text-gray-600 mb-4">Powerful tool for managing projects with task tracking and team collaboration features.</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Starting at $186/mo</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
<div class="bg-white rounded-lg overflow-hidden shadow-sm group hover:shadow-lg transition-all duration-300">
<img src="https://public.readdy.ai/ai/img_res/20c94cb620aec9e7494c670295063f67.jpg" alt="Management Consulting" class="w-full h-48 object-cover">
<div class="p-6">
<h3 class="text-xl font-semibold text-gray-900 mb-2">Management Consulting</h3>
<p class="text-gray-600 mb-4">Expert consulting services to drive business success through strategic planning and implementation.</p>
<div class="flex justify-between items-center">
<span class="text-primary font-semibold">Custom Quote</span>
<button class="bg-primary text-white px-4 py-2 !rounded-button hover:bg-primary/90">Learn More</button>
</div>
</div>
</div>
</div>
</div>
</section>
<section id="about" class="py-20">
<div class="container mx-auto px-6">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
<div>
<img src="https://public.readdy.ai/ai/img_res/fd7108d26e12ee1a32733ebb93f0a3b9.jpg" alt="About Us" class="rounded-lg shadow-lg">
</div>
<div>
<h2 class="text-4xl font-bold text-gray-900 mb-6">Why Choose Walpberry</h2>
<div class="space-y-6">
<div class="flex items-start space-x-4">
<div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
<i class="ri-award-line text-primary text-2xl"></i>
</div>
<div>
<h3 class="text-xl font-semibold text-gray-900 mb-2">Industry Expertise</h3>
<p class="text-gray-600">Over 15 years of experience in delivering innovative solutions across industries.</p>
</div>
</div>
<div class="flex items-start space-x-4">
<div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
<i class="ri-team-line text-primary text-2xl"></i>
</div>
<div>
<h3 class="text-xl font-semibold text-gray-900 mb-2">Dedicated Team</h3>
<p class="text-gray-600">Expert professionals committed to delivering excellence in every project.</p>
</div>
</div>
<div class="flex items-start space-x-4">
<div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
<i class="ri-customer-service-line text-primary text-2xl"></i>
</div>
<div>
<h3 class="text-xl font-semibold text-gray-900 mb-2">24/7 Support</h3>
<p class="text-gray-600">Round-the-clock assistance ensuring your business never stops.</p>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="py-20 bg-gray-50">
<div class="container mx-auto px-6">
<div class="text-center mb-16">
<h2 class="text-4xl font-bold text-gray-900 mb-4">Our Success Stories</h2>
<p class="text-xl text-gray-600">See how we've helped businesses achieve their goals</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<div class="bg-white p-8 rounded-lg shadow-sm">
<div class="flex items-center mb-6">
<img src="https://public.readdy.ai/ai/img_res/0533f7f590e5ca6f851167874daa0a96.jpg" alt="Client" class="w-12 h-12 rounded-full">
<div class="ml-4">
<h4 class="font-semibold text-gray-900">State House Multipurpose Co-operative Society Limited</h4>
<p class="text-gray-600">President, Ilechukwu Aldrich-Bennet</p>
</div>
</div>
<p class="text-gray-700">"Walpberry's cloud solutions transformed our infrastructure, resulting in 40% improved efficiency and significant cost savings."</p>
</div>
<div class="bg-white p-8 rounded-lg shadow-sm">
<div class="flex items-center mb-6">
<img src="https://public.readdy.ai/ai/img_res/6ae9db9d96e7dc33f51de93b3f338508.jpg" alt="Client" class="w-12 h-12 rounded-full">
<div class="ml-4">
<h4 class="font-semibold text-gray-900">Fair Money Micro Finance Bank</h4>
<p class="text-gray-600">BDM, Mr. Peter Ogundayo</p>
</div>
</div>
<p class="text-gray-700">"The mobile banking solution developed by Walpberry has revolutionized how we serve our customers."</p>
</div>
<div class="bg-white p-8 rounded-lg shadow-sm">
<div class="flex items-center mb-6">
<img src="https://public.readdy.ai/ai/img_res/a2a9d746a96996bc6086092a09079ed0.jpg" alt="Client" class="w-12 h-12 rounded-full">
<div class="ml-4">
<h4 class="font-semibold text-gray-900">The Regent School, Abuja</h4>
<p class="text-gray-600">Mr. Andrew Williams. Principal</p>
</div>
</div>
<p class="text-gray-700">"I am incredibly impressed with Walpberry School Management System. It has streamlined our administrative tasks, enhanced communication. It has boosted the overall productivity of the school by decreasing the time to maintain records and increase accuracy in data organization."</p>
</div>
</div>
</div>
</section>
<section id="contact" class="py-20">
<div class="container mx-auto px-6">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
<div>
<h2 class="text-4xl font-bold text-gray-900 mb-6">Get in Touch</h2>
<p class="text-xl text-gray-600 mb-8">Ready to transform your business? Let's talk about your project.</p>
<div class="space-y-6">
<div class="flex items-center space-x-4">
<div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
<i class="ri-map-pin-line text-primary text-2xl"></i>
</div>
<div>
<h3 class="font-semibold text-gray-900">Visit Us</h3>
<p class="text-gray-600">Suite BE 12, APO Sparklight Mall, Durumi 2, Opposite Living Faith Church, Abuja</p>
</div>
</div>
<div class="flex items-center space-x-4">
<div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
<i class="ri-phone-line text-primary text-2xl"></i>
</div>
<div>
<h3 class="font-semibold text-gray-900">Call Us</h3>
<p class="text-gray-600">+234 (814) 214 7697, +234 (805) 561 5967</p>
</div>
</div>
<div class="flex items-center space-x-4">
<div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
<i class="ri-mail-line text-primary text-2xl"></i>
</div>
<div>
<h3 class="font-semibold text-gray-900">Email Us</h3>
<p class="text-gray-600">enquiry@wcsltd.com.ng</p>
</div>
</div>
</div>
</div>
<form action="https://wcsltd.com.ng/send_email.php" method="POST" class="space-y-6">
    <div>
        <label class="block text-gray-700 mb-2" for="name">Name</label>
        <input type="text" id="name" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" placeholder="Your name" required>
    </div>
    <div>
        <label class="block text-gray-700 mb-2" for="email">Email</label>
        <input type="email" id="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" placeholder="Your email" required>
    </div>
    <div>
        <label class="block text-gray-700 mb-2" for="message">Message</label>
        <textarea id="message" name="message" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" placeholder="Your message" required></textarea>
    </div>
    <button type="submit" class="w-full bg-primary text-white py-3 !rounded-button hover:bg-primary/90 cursor-pointer">Send Message</button>
</form>
</div>
</div>
</section>
</main>
<footer class="bg-gray-900 text-white py-12">
<div class="container mx-auto px-6">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
<div>
<h3 class="h-6 mb-6"><img src="https://static.readdy.ai/image/82c6820a3347ae2b6ddf9b25c3ea6456/464d23c3d19158d3ed914a085702dd30.png" alt="logo" class="h-full"></h3>
<p class="text-gray-400">Empowering businesses through innovative technology solutions.</p>
</div>
<div>
<h4 class="font-semibold mb-6">Quick Links</h4>
<ul class="space-y-3">
<li><a href="#" class="text-gray-400 hover:text-white">Services</a></li>
<li><a href="#" class="text-gray-400 hover:text-white">About Us</a></li>
<li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
<li><a href="#" class="text-gray-400 hover:text-white">Client Portal</a></li>
</ul>
</div>
<div>
<h4 class="font-semibold mb-6">Services</h4>
<ul class="space-y-3">
<li><a href="#" class="text-gray-400 hover:text-white">Web Development</a></li>
<li><a href="#" class="text-gray-400 hover:text-white">Cloud Services</a></li>
<li><a href="#" class="text-gray-400 hover:text-white">Mobile Apps</a></li>
<li><a href="#" class="text-gray-400 hover:text-white">Data Analytics</a></li>
</ul>
</div>
<div>
<h4 class="font-semibold mb-6">Newsletter</h4>
<p class="text-gray-400 mb-4">Subscribe to our newsletter for updates.</p>
<form class="flex">
<input type="email" class="flex-1 px-4 py-2 rounded-l-lg focus:outline-none" placeholder="Your email" size="13">
<button type="submit" class="bg-primary px-6 py-2 rounded-r-lg hover:bg-primary/90 cursor-pointer">Subscribe</button>
</form>
</div>
</div>
<div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
<p class="text-gray-400">&copy; 2025 Walpberry. All rights reserved.</p>
<div class="flex space-x-6 mt-4 md:mt-0">
<a href="#" class="text-gray-400 hover:text-white">
<i class="ri-facebook-fill text-xl"></i>
</a>
<a href="#" class="text-gray-400 hover:text-white">
<i class="ri-twitter-fill text-xl"></i>
</a>
<a href="#" class="text-gray-400 hover:text-white">
<i class="ri-linkedin-fill text-xl"></i>
</a>
<a href="#" class="text-gray-400 hover:text-white">
<i class="ri-instagram-fill text-xl"></i>
</a>
</div>
</div>
</div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function() {
const mobileMenuBtn = document.querySelector('button.md\\:hidden');
const nav = document.querySelector('.md\\:flex');
mobileMenuBtn.addEventListener('click', function() {
nav.classList.toggle('hidden');
});
const productButtons = document.querySelectorAll('#products button');
productButtons.forEach(button => {
button.addEventListener('click', function() {
const productName = this.closest('.bg-white').querySelector('h3').textContent;
const productPrice = this.closest('.bg-white').querySelector('.text-primary').textContent;
const modal = document.createElement('div');
modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
modal.innerHTML = `
<div class="bg-white p-8 rounded-lg max-w-md w-full mx-4">
<h3 class="text-2xl font-bold mb-4">Learn More About ${productName}</h3>
<p class="text-gray-600 mb-4">Thank you for your interest in ${productName}. Our team will contact you with more information about pricing and features.</p>
<p class="text-primary font-semibold mb-6">${productPrice}</p>
<button class="bg-primary text-white px-6 py-2 !rounded-button hover:bg-primary/90 w-full">Close</button>
</div>
`;
document.body.appendChild(modal);
modal.querySelector('button').onclick = () => modal.remove();
});
});
const form = document.querySelector('form');
form.addEventListener('submit', function(e) {
e.preventDefault();
const formData = new FormData(form);
console.log('Form submitted:', Object.fromEntries(formData));
form.reset();
});
});
</script>
</body>
</html>