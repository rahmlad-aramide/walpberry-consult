<?php include 'header.php'; ?>

<!-- Products Section -->
<section class="products-section" style="padding: 60px 0; background-color: #ffffff; font-family: 'Segoe UI', sans-serif;">
  <div class="container" style="max-width: 1200px; margin: auto; padding: 0 20px;">
    <div class="section-title" style="text-align: center; margin-bottom: 40px;">
      <h2 style="font-size: 36px; color: #222;">Our Products</h2>
      <p style="font-size: 18px; color: #555;">Innovative solutions designed for modern businesses</p>
    </div>

    <div class="product-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
      <!-- Product Item -->
      <?php
        $products = [
          ["title" => "E-commerce Platform", "desc" => "A full solution for online businesses with payment gateways & inventory.", "price" => "$1,400/yr"],
          ["title" => "Loan Platform", "desc" => "Seamless lending platform with BudPay, eTranzact, and Remita integration.", "price" => "$1,400/yr"],
          ["title" => "Logic Invoice", "desc" => "Smart invoicing with automated billing and payment tracking.", "price" => "$100/mo"],
          ["title" => "School Management", "desc" => "All-in-one school system with attendance, grades & resource tools.", "price" => "$1,400/yr"],
          ["title" => "WalpExam", "desc" => "Electronic exam system with powerful testing & assessment tools.", "price" => "$150/mo"],
          ["title" => "ERP & ECM", "desc" => "Enterprise resource planning and content management in one.", "price" => "$599/mo"],
          ["title" => "Project Management", "desc" => "Track projects, tasks and team collaboration efficiently.", "price" => "$186/mo"],
          ["title" => "Management Consulting", "desc" => "Expert consulting services for strategic business growth.", "price" => "Custom Quote"]
        ];

        foreach ($products as $product) {
          echo '<div style="background: #f8f8f8; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; transition: all 0.3s ease;">
                  <h3 style="font-size: 22px; color: #007BFF; margin-bottom: 10px;">' . $product["title"] . '</h3>
                  <p style="font-size: 15px; color: #555; margin-bottom: 15px;">' . $product["desc"] . '</p>
                  <span style="display: inline-block; padding: 10px 20px; background-color: #007BFF; color: #fff; border-radius: 5px; font-size: 14px;">' . $product["price"] . '</span>
                </div>';
        }
      ?>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
