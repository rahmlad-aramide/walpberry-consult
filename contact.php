<?php include 'header.php'; ?>

<!-- Contact Section -->
<section class="contact-section" style="padding: 60px 0; background-color: #ffffff; font-family: 'Segoe UI', sans-serif;">
  <div class="container" style="max-width: 1200px; margin: auto; padding: 0 20px;">
    <div class="section-title" style="text-align: center; margin-bottom: 40px;">
      <h2 style="font-size: 36px; color: #222;">Get in Touch</h2>
      <p style="font-size: 18px; color: #555;">Ready to transform your business? Let's talk about your project.</p>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] == 'true'): ?>
      <div style="padding: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px; text-align: center;">
        ✅ Your message has been sent successfully!
      </div>
    <?php endif; ?>

    <div class="contact-content" style="display: flex; flex-wrap: wrap; gap: 40px;">
      <!-- Contact Form -->
      <div class="contact-form" style="flex: 1; min-width: 300px;">
        <form action="send_message.php" method="post">
          <input type="text" name="name" placeholder="Your Name" required style="width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;">
          <input type="email" name="email" placeholder="Your Email" required pattern="[^@\s]+@[^@\s]+\.[^@\s]+" title="Enter a valid email address" style="width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;">
          <textarea name="message" placeholder="Your Message" rows="6" required style="width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px;"></textarea>

          <!-- Google reCAPTCHA -->
          <div class="g-recaptcha" data-sitekey="YOUR_SITE_KEY"></div>
          <script src="https://www.google.com/recaptcha/api.js" async defer></script>

          <button type="submit" style="padding: 15px 30px; background-color: #007BFF; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">Send Message</button>
        </form>
      </div>

      <!-- Contact Info + Map -->
      <div class="contact-info" style="flex: 1; min-width: 300px;">
        <h4 style="margin-bottom: 15px; font-size: 20px; color: #007BFF;">Visit Us</h4>
        <p style="margin-bottom: 10px; color: #555;">Suite BE 12, APO Sparklight Mall, Durumi 2, Opposite Living Faith Church, Abuja</p>

        <h4 style="margin-top: 20px; margin-bottom: 15px; font-size: 20px; color: #007BFF;">Call Us</h4>
        <p style="margin-bottom: 10px; color: #555;">+234 (814) 214 7697, +234 (805) 561 5967</p>

        <h4 style="margin-top: 20px; margin-bottom: 15px; font-size: 20px; color: #007BFF;">Email Us</h4>
        <p style="margin-bottom: 10px; color: #555;">enquiry@wcsltd.com.ng</p>

        <!-- Google Map -->
        <div style="margin-top: 30px;">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3939.5813849899816!2d7.46436177457633!3d9.01432128850747!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e7546d263dca1%3A0x2a9f7852d7c8d823!2sSparklight%20Mall!5e0!3m2!1sen!2sng!4v1712222220000!5m2!1sen!2sng"
            width="100%" height="250" style="border:0; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
