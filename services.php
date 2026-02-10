<?php include 'header.php'; ?>

<!-- Services Section -->
<section class="services-section" style="padding: 60px 0; background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif;">
  <div class="container" style="max-width: 1200px; margin: auto; padding: 0 20px;">
    <div class="section-title" style="text-align: center; margin-bottom: 40px;">
      <h2 style="font-size: 36px; color: #222;">Our Services</h2>
      <p style="font-size: 18px; color: #555;">Comprehensive solutions tailored to your business needs</p>
    </div>

    <div class="services-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
      <?php
        $services = [
          ["title" => "Website Development", "desc" => "Custom-built websites that drive results and enhance your digital presence."],
          ["title" => "Cloud Services", "desc" => "Scalable cloud solutions for modern business infrastructure needs."],
          ["title" => "Mobile Development", "desc" => "Native and cross-platform mobile applications for iOS and Android."],
          ["title" => "Data Analytics", "desc" => "Transform your data into actionable insights with advanced analytics."],
          ["title" => "Customer Support", "desc" => "24/7 dedicated support services to ensure customer satisfaction."],
          ["title" => "Security Solutions", "desc" => "Comprehensive security systems and surveillance solutions."]
        ];

        foreach ($services as $service) {
          echo '<div style="background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); transition: transform 0.3s;">
                  <h3 style="font-size: 22px; color: #007BFF; margin-bottom: 10px;">' . $service["title"] . '</h3>
                  <p style="font-size: 15px; color: #666; line-height: 1.6;">' . $service["desc"] . '</p>
                </div>';
        }
      ?>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
