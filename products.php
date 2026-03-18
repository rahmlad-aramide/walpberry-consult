<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<?php include 'header.php'; ?>
<body class="bg-white text-dark">
<?php include 'navigation.php'; ?>

<?php
  $products = [
    ["title" => "E-commerce Platform", "desc" => "A full solution for online businesses with payment gateways & inventory management.", "price" => "1,400", "unit" => "/yr", "icon" => "ri-shopping-cart-2-line"],
    ["title" => "Loan Platform", "desc" => "Seamless lending platform with BudPay, eTranzact, and Remita integration.", "price" => "1,400", "unit" => "/yr", "icon" => "ri-bank-line"],
    ["title" => "Logic Invoice", "desc" => "Smart invoicing with automated billing and payment tracking for modern teams.", "price" => "100", "unit" => "/mo", "icon" => "ri-bill-line"],
    ["title" => "School Management", "desc" => "All-in-one school system with attendance, grades & resource management tools.", "price" => "1,400", "unit" => "/yr", "icon" => "ri-graduation-cap-line"],
    ["title" => "WalpExam", "desc" => "Electronic exam system with powerful testing, assessment, and proctoring tools.", "price" => "150", "unit" => "/mo", "icon" => "ri-edit-box-line"],
    ["title" => "ERP & ECM", "desc" => "Integrated enterprise resource planning and content management in one unified suite.", "price" => "599", "unit" => "/mo", "icon" => "ri-stack-line"],
    ["title" => "Project Management", "desc" => "Track projects, tasks, and team collaboration efficiently with agile workflows.", "price" => "186", "unit" => "/mo", "icon" => "ri-todo-line"],
    ["title" => "Management Consulting", "desc" => "Expert consulting services for strategic business growth and digital scaling.", "price" => "Custom", "unit" => "Quote", "icon" => "ri-discuss-line"]
  ];
?>

<section id="product-catalog" class="py-24 bg-white">
  <div class="container mx-auto px-6">
    <div class="max-w-3xl mx-auto text-center mb-20">
      <h2 class="text-primary font-bold tracking-widest uppercase text-sm mb-4">Product Ecosystem</h2>
      <h3 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Robust Tools for Every Industry</h3>
      <p class="text-lg text-gray-600">
        Our proprietary software suite is engineered to solve specific operational challenges, helping you scale faster and work smarter.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
      <?php foreach ($products as $product): ?>
        <div class="group flex flex-col bg-white rounded-md border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
          
          <div class="p-8 flex-grow">
            <div class="w-12 h-12 bg-primary/5 rounded-lg flex items-center justify-center mb-6 group-hover:bg-primary transition-colors duration-300">
              <i class="<?php echo $product['icon']; ?> text-primary text-2xl group-hover:text-white"></i>
            </div>
            
            <h4 class="text-xl font-bold text-gray-900 mb-3"><?php echo $product['title']; ?></h4>
            <p class="text-gray-600 text-sm leading-relaxed mb-6">
              <?php echo $product['desc']; ?>
            </p>
          </div>

          <div class="px-8 pb-8 pt-6 bg-gray-50/50 border-t border-gray-50 rounded-b-md">
            <div class="flex flex-col mb-4">
              <span class="text-[10px] uppercase text-gray-400 font-bold tracking-widest">Investment</span>
              <div class="flex items-baseline text-gray-900">
                <?php if ($product['price'] !== "Custom"): ?>
                  <span class="text-xl font-bold text-primary">$</span>
                  <span class="text-3xl font-extrabold tracking-tight"><?php echo $product['price']; ?></span>
                  <span class="text-gray-500 text-sm font-medium ml-1"><?php echo $product['unit']; ?></span>
                <?php else: ?>
                  <span class="text-2xl font-extrabold tracking-tight">Custom Quote</span>
                <?php endif; ?>
              </div>
            </div>
            
            <a href="/contact" class="block text-center w-full bg-primary text-white font-bold py-3 rounded-button hover:bg-blue-700 transition-all shadow-md shadow-primary/20">
              Get Started
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
<?php include 'script.php'; ?>
</body>
</html>
