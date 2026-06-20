<footer class="footer">
  <div class="container">
    <div class="footer__inner glass">
      <div class="footer__brand">
        <a href="/" class="navbar__logo">A<span>M</span></a>
        <p>UI/UX Designer & Front-End Developer crafting thoughtful digital experiences from Jakarta.</p>

        <div class="footer__academic">
          <div class="footer__heading">Academic Project Info</div>
          <div class="footer__academic-grid">
            <span class="footer__academic-label">Nama</span>
            <span class="footer__academic-value">Akmal Mahesa Herdaka</span>
            <span class="footer__academic-label">Program Studi</span>
            <span class="footer__academic-value">Teknologi Informasi</span>
            <span class="footer__academic-label">Universitas</span>
            <span class="footer__academic-value">Telkom University Jakarta</span>
          </div>
        </div>
      </div>

      <div>
        <div class="footer__heading">Navigation</div>
        <div class="footer__links">
          <a href="/">Home</a>
          <a href="/#work">Work</a>
          <a href="/#about">About</a>
          <a href="/#guestbook">Guestbook</a>
          <a href="/#contact">Contact</a>
        </div>
      </div>

      <div>
        <div class="footer__heading">Connect</div>
        <div class="footer__links">
          <a href="https://www.instagram.com/amnahesa" target="_blank" rel="noopener noreferrer">Instagram</a>
          <a href="https://github.com/akmalmahesa" target="_blank" rel="noopener noreferrer">GitHub</a>
          <a href="https://www.linkedin.com/in/akmal-mahesa-herdaka-39ab64290/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
        </div>
      </div>
    </div>

    <div class="footer__bottom">
      <span class="footer__copyright">&copy; <?= date('Y') ?> Akmal Mahesa Herdaka. All rights reserved.</span>

      <button class="footer__server-badge" id="serverBadgeToggle" aria-expanded="false" aria-controls="serverDetails">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
        Deployed on Azure, Apache, PHP
      </button>

      <div class="footer__server-details" id="serverDetails">
        <?php include __DIR__ . '/../partials/server-status.php'; ?>
      </div>
    </div>
  </div>
</footer>

<script src="<?= asset('js/main.js') ?>"></script>
<script src="<?= asset('js/fish.js') ?>"></script>
</body>
</html>
