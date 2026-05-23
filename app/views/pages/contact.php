<?php
$page_title = 'Contact — Mganic Technology';
require __DIR__ . '/../layouts/header.php';
?>
<div class="mt-4 glass rounded-4 p-4">
  <h1 class="fw-black">Contact</h1>
  <p class="text-white-50">Send us a message and we’ll get back to you soon.</p>

  <div class="mb-3 d-flex gap-2 flex-wrap">
    <a class="btn btn-neon" href="https://wa.me/255675576415?text=Hello%20Mganic%20Technology%2C%20I%20have%20a%20question%20about%20your%20services" target="_blank" rel="noopener noreferrer">WhatsApp</a>
    <a class="btn glass" href="/blog/index.php?path=contact" aria-label="Refresh contact form">Contact form</a>
  </div>

  <?php if (!empty($_GET['sent'])): ?>
    <div class="alert alert-success glass" role="alert">
      Message sent! Thanks for reaching out.
    </div>
  <?php endif; ?>

  <form class="mt-3" method="POST" action="/blog/index.php?path=contact-submit">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
    <div class="mb-3">
      <input class="form-control glass" name="name" placeholder="Your name" required />
    </div>
    <div class="mb-3">
      <input class="form-control glass" name="email" type="email" placeholder="Email" required />
    </div>
    <div class="mb-3">
      <input class="form-control glass" name="phone" type="tel" placeholder="Phone" required />
    </div>

    <div class="mb-3">
      <textarea class="form-control glass" name="message" rows="4" placeholder="Message" required></textarea>
    </div>

    <button class="btn btn-neon" type="submit">Send</button>

  </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

