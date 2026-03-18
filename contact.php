<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<?php include 'header.php'; ?>
<body class="bg-white text-dark">
<?php include 'navigation.php'; ?>

<!-- Contact Section -->
<section id="contact-page" class="py-24 bg-white">
  <div class="container mx-auto px-6">
    <div class="max-w-3xl mx-auto text-center mb-16">
      <h2 class="text-primary font-bold tracking-tight uppercase text-sm mb-4">Contact Us</h2>
      <h3 class="text-4xl font-extrabold text-gray-900 mb-6">Let's Discuss Your Next Big Idea</h3>
      <p class="text-lg text-gray-600">Ready to transform your business? Our team is standing by to provide expert consultation and technical support.</p>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] == 'true'): ?>
      <div class="max-w-4xl mx-auto mb-10 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center justify-center space-x-3 shadow-sm">
        <i class="ri-checkbox-circle-fill text-xl"></i>
        <span class="font-medium">Your message has been sent successfully! We'll be in touch shortly.</span>
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      
      <div class="lg:col-span-7 bg-slate-50 p-8 md:p-12 rounded-lg border border-slate-100 shadow-sm">
        <form action="send_message.php" method="post" class="space-y-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
              <label class="text-sm font-bold text-gray-700 uppercase" for="name">Full Name</label>
              <input type="text" name="name" id="name" placeholder="John Doe" required 
                class="w-full px-4 py-4 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
            </div>
            <div class="space-y-2">
              <label class="text-sm font-bold text-gray-700 uppercase" for="email">Email Address</label>
              <input type="email" name="email" id="email" placeholder="john@example.com" required 
                class="w-full px-4 py-4 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
            </div>
          </div>

          <div class="space-y-2">
            <label class="text-sm font-bold text-gray-700 uppercase" for="message">Message Details</label>
            <textarea name="message" id="message" rows="6" placeholder="Tell us about your project or inquiry..." required 
              class="w-full px-4 py-4 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"></textarea>
          </div>

          <div class="py-2">
            <div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div>
          </div>

          <button type="submit" class="bg-primary text-white font-bold py-4 px-10 rounded-button hover:bg-blue-700 transition-all shadow-lg shadow-primary/25 flex items-center space-x-2">
            <span>Send Message</span>
            <i class="ri-send-plane-fill"></i>
          </button>
        </form>
      </div>

      <div class="lg:col-span-5 space-y-10">
        
        <div class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-8">
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
              <i class="ri-map-pin-fill text-primary text-xl"></i>
            </div>
            <div>
              <h4 class="font-bold text-gray-900 mb-1">Visit Our Office</h4>
              <p class="text-gray-600 text-sm leading-relaxed">
                Suite BE 12, APO Sparklight Mall, Durumi 2,<br>
                Opposite Living Faith Church, Abuja, Nigeria.
              </p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
              <i class="ri-phone-fill text-primary text-xl"></i>
            </div>
            <div>
              <h4 class="font-bold text-gray-900 mb-1">Call for Inquiry</h4>
              <p class="text-gray-600 text-sm">+234 (814) 214 7697</p>
              <p class="text-gray-600 text-sm">+234 (805) 561 5967</p>
            </div>
          </div>

          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
              <i class="ri-mail-fill text-primary text-xl"></i>
            </div>
            <div>
              <h4 class="font-bold text-gray-900 mb-1">Email Us</h4>
              <a href="mailto:enquiry@wcsltd.com.ng" class="text-primary text-sm hover:underline font-medium">enquiry@wcsltd.com.ng</a>
            </div>
          </div>
        </div>

        <div class="w-full h-72 rounded-lg overflow-hidden shadow-md border border-gray-200">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.5103382319735!2d7.471211174135578!3d9.017122489176584!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e0d777a8ae205%3A0xe02664fb7d99f529!2sSparklight%20plaza!5e0!3m2!1sen!2sng!4v1771519379122!5m2!1sen!2sng"
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>

    </div>
  </div>
</section>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<?php include 'footer.php'; ?>
<?php include 'script.php'; ?>
</body>
</html>
