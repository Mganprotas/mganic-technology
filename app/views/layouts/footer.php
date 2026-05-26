<?php declare(strict_types=1); ?>
  </main>

  <footer class="py-5 mt-4">
    <div class="container">
      <div class="row g-3">
        <div class="col-12 col-md-6">
          <div class="glass rounded-4 p-4 h-100">
            <h5 class="fw-bold mb-2">Mganic Technology</h5>
            <div class="text-white-50">Making technology simple, fun, and useful for everyone.</div>
            <div class="mt-3 d-flex gap-3">
              <a class="text-white" href="#" aria-label="Twitter">𝕏</a>
              <a class="text-white" href="#" aria-label="Facebook">f</a>
              <a class="text-white" href="#" aria-label="Instagram">⌁</a>
              <a class="text-white" href="#" aria-label="GitHub">⌂</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="glass rounded-4 p-4">
            <div class="fw-bold">Quick Links</div>
            <div class="d-flex flex-wrap gap-3 mt-3">
              <a class="text-white-50 text-decoration-none" href="<?= htmlspecialchars(route_url('index.php?path=blog'), ENT_QUOTES, 'UTF-8') ?>">Blog</a>
              <a class="text-white-50 text-decoration-none" href="<?= htmlspecialchars(route_url('index.php?path=ai-tools'), ENT_QUOTES, 'UTF-8') ?>">AI Tools</a>
              <a class="text-white-50 text-decoration-none" href="<?= htmlspecialchars(route_url('index.php?path=cybersecurity'), ENT_QUOTES, 'UTF-8') ?>">Cybersecurity</a>
              <a class="text-white-50 text-decoration-none" href="<?= htmlspecialchars(route_url('index.php?path=contact'), ENT_QUOTES, 'UTF-8') ?>">Contact</a>
            </div>
            <div class="text-white-50 mt-3">© <?= date('Y') ?> Mganic Technology. All rights reserved.</div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= htmlspecialchars(asset_url('assets/app.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
</body>
</html>


