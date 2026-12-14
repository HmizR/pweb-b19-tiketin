    </main>
  </div>
</div>
<nav class="bottomnav d-lg-none">
  <?php foreach ($nav as $key => [$label, $icon, $href]): ?>
    <a class="<?= $active === $key ? 'active' : '' ?>" href="<?= BASE_URL . '/' . $href ?>"><i class="bi <?= $icon ?>"></i><span><?= $label ?></span></a>
  <?php endforeach; ?>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
