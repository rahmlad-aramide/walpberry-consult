<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<?php include 'header.php'; ?>
<body class="bg-white text-dark">
<?php include 'navigation.php'; ?>

<?php
  $services = [
    [
      "title" => "Web Development Services", 
      "desc" => "Custom-built, high-performance websites and web applications designed to scale with your business growth.",
      "icon" => "ri-global-line"
    ],
    [
      "title" => "Software Development", 
      "desc" => "Tailored enterprise software solutions and desktop applications built to optimize specific business workflows.",
      "icon" => "ri-code-box-line"
    ],
    [
      "title" => "IoT & Cloud Services", 
      "desc" => "Seamlessly connecting smart devices and scaling infrastructure with secure, real-time cloud architecture.",
      "icon" => "ri-cloud-line"
    ],
    [
      "title" => "ITES R&D Services", 
      "desc" => "Specialized Research and Development for IT-Enabled Services to drive innovation and emerging tech adoption.",
      "icon" => "ri-flask-line"
    ],
    [
      "title" => "HR & Management Consulting", 
      "desc" => "Strategic workforce optimization and management consulting to improve organizational efficiency and growth.",
      "icon" => "ri-briefcase-line"
    ],
    [
      "title" => "Android & iOS Development", 
      "desc" => "High-performance native and cross-platform mobile experiences that engage users and drive retention.",
      "icon" => "ri-smartphone-line"
    ],
    [
      "title" => "Banking App Solutions", 
      "desc" => "Secure, compliant, and user-centric FinTech solutions designed for modern digital banking ecosystems.",
      "icon" => "ri-bank-card-line"
    ],
    [
      "title" => "Data Analytics, AI & ML", 
      "desc" => "Transforming raw data into actionable intelligence using advanced Machine Learning and Artificial Intelligence.",
      "icon" => "ri-brain-line"
    ],
    [
      "title" => "Outsourced Customer Support", 
      "desc" => "Professional 24/7 helpdesk and customer success services to ensure seamless communication with your clients.",
      "icon" => "ri-customer-service-2-line"
    ],
    [
      "title" => "Ubuntu Networking Services", 
      "desc" => "Expert Linux-based network configuration, server maintenance, and secure infrastructure management.",
      "icon" => "ri-node-tree"
    ],
    [
      "title" => "Security & Power Solutions", 
      "desc" => "Professional CCTV surveillance installation paired with robust inverter systems for uninterrupted security.",
      "icon" => "ri-shield-check-line"
    ]
  ];
?>

<section id="services-page" class="py-24 bg-slate-50">
  <div class="container mx-auto px-6">
    <div class="max-w-3xl mx-auto text-center mb-20">
      <h2 class="text-primary font-bold tracking-widest uppercase text-sm mb-4">What We Offer</h2>
      <h3 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Innovative Solutions for Modern Challenges</h3>
      <p class="text-lg text-gray-600 leading-relaxed">
        We provide a comprehensive ecosystem of technical services designed to streamline operations and foster digital transformation.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php foreach ($services as $service): ?>
        <div class="group bg-white p-10 rounded-md border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
          <div class="w-16 h-16 bg-primary/5 rounded-lg flex items-center justify-center mb-8 group-hover:bg-primary transition-colors duration-300">
            <i class="<?php echo $service['icon']; ?> text-primary text-3xl group-hover:text-white"></i>
          </div>
          
          <h4 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">
            <?php echo $service['title']; ?>
          </h4>
          
          <p class="text-gray-600 leading-relaxed mb-8">
            <?php echo $service['desc']; ?>
          </p>

          <a href="/contact" class="inline-flex items-center text-primary font-bold text-sm uppercase tracking-wider group-hover:translate-x-2 transition-transform">
            Request Quote <i class="ri-arrow-right-line ml-2"></i>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="mt-20 bg-primary rounded-lg p-10 md:p-16 text-center shadow-xl shadow-primary/20">
      <h4 class="text-3xl font-extrabold text-white mb-4">Ready to start your digital journey?</h4>
      <p class="text-blue-100 text-lg mb-10 max-w-2xl mx-auto">
        Join the numerous organizations that have optimized their workflow through our expert consulting and engineering services.
      </p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="/contact" class="bg-white text-primary px-8 py-4 rounded-button font-bold hover:bg-blue-50 transition-colors">
          Book a Consultation
        </a>
        <a href="mailto:enquiry@wcsltd.com.ng" class="bg-primary border-2 border-white/30 text-white px-8 py-4 rounded-button font-bold hover:bg-white/10 transition-colors">
          Email Our Team
        </a>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
<?php include 'script.php'; ?>
</body>
</html>
