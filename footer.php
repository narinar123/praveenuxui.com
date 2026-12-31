    <!-- back to top part start -->
    <button id="back-to-top" title="Back to Top">
      <i class="fas fa-arrow-up"></i>
    </button>
    <!-- back to top part end -->

    <style id="footer-polish">
      .site-contact-links {
        margin-top: 12px;
        font-size: 13px;
        line-height: 1.7;
        color: #52525B;
        text-align: center;
      }
      .site-contact-links a {
        color: #C2410C;
        text-decoration: none;
        font-weight: 500;
      }
      .site-contact-links a:hover {
        text-decoration: underline;
      }
      .site-contact-cta {
        margin-top: 6px;
        font-size: 12px;
        opacity: 0.9;
      }
      body.dark-theme .site-contact-links {
        color: #A1A1AA;
      }
      body.dark-theme .site-contact-links a {
        color: #FF5722;
      }
      .site-contact-sep {
        margin: 0 6px;
        opacity: 0.45;
      }
    </style>

    <!-- footer part start -->
    <footer class="footer-area">
      <div class="container">
        <div class="text text-center">
          <p>© Praveen Kumar K &nbsp;2026 &nbsp;·&nbsp; UX/UI Architect &amp; AI Agentic Design Strategist</p>
          <div class="site-contact-links">
            <div>Open to Senior/Principal UX Architect roles, AI/UX consulting, design system builds, and team training.</div>
            <div>
              <a href="https://linkedin.com/in/praveenkumarkanneganti" target="_blank" rel="noopener">LinkedIn</a>
              <span class="site-contact-sep">|</span>
              Projects &amp; AI consults: <a href="mailto:info@praveenuxui.com">info@praveenuxui.com</a>
              <span class="site-contact-sep">|</span>
              Jobs: <a href="mailto:job@praveenuxui.com">job@praveenuxui.com</a>
              <span class="site-contact-sep">|</span>
              Training: <a href="mailto:training@praveenuxui.com">training@praveenuxui.com</a>
            </div>
            <div class="site-contact-cta">
              Portfolio: <a href="https://praveenuxui.com/portfolio">praveenuxui.com/portfolio</a>
              <span class="site-contact-sep">·</span>
              Roles: <a href="mailto:job@praveenuxui.com">job@praveenuxui.com</a>
              <span class="site-contact-sep">·</span>
              Projects/AI consults: <a href="mailto:info@praveenuxui.com">info@praveenuxui.com</a>
              <span class="site-contact-sep">·</span>
              Training: <a href="mailto:training@praveenuxui.com">training@praveenuxui.com</a>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <!-- footer part end -->
  </div>

  <!-- JS here -->
  <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
  <script src="assets/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/jquery.magnific-popup.min.js"></script>
  <script src="assets/js/ajax-form.js"></script>
  <script src="assets/js/clipboard.min.js"></script>
  <script src="assets/js/slick.min.js"></script>
  <script src="assets/js/script.js"></script>
  <script src="assets/js/animations.js"></script>
  <!-- anti-copy-guard-start -->
  <?php
  // OPTION: set to false anytime to disable protection globally
  $__strictProtect = true;
  $__reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
  $__isAdminArea = (bool)preg_match('#^/(admin|workspace|cloud|login)(\/|$)#', $__reqPath);
  if ($__strictProtect && !$__isAdminArea):
  ?>
  <style id="strict-protect-css">
    body {
      -webkit-user-select: none !important;
      -moz-user-select: none !important;
      -ms-user-select: none !important;
      user-select: none !important;
      -webkit-touch-callout: none !important;
    }
    input, textarea, [contenteditable="true"], .CodeMirror, .monaco-editor {
      -webkit-user-select: text !important;
      -moz-user-select: text !important;
      user-select: text !important;
    }
    img {
      pointer-events: none !important;
      -webkit-user-drag: none !important;
      user-drag: none !important;
    }
    @media print {
      body { display: none !important; }
    }
  </style>
  <script>
  (function () {
    function inField(el) {
      return !!(el && el.closest && el.closest('input, textarea, [contenteditable="true"], .CodeMirror, .monaco-editor'));
    }
    ['contextmenu', 'copy', 'cut', 'dragstart', 'selectstart'].forEach(function (ev) {
      document.addEventListener(ev, function (e) {
        if (!inField(e.target)) e.preventDefault();
      }, { capture: true });
    });
    document.addEventListener('keydown', function (e) {
      if (inField(e.target)) return;
      var k = (e.key || '').toLowerCase();
      var ctrl = e.ctrlKey || e.metaKey;
      if (
        k === 'f12' ||
        (ctrl && (k === 'c' || k === 'x' || k === 'u' || k === 's' || k === 'p' || k === 'a')) ||
        (ctrl && e.shiftKey && (k === 'i' || k === 'j' || k === 'c'))
      ) {
        e.preventDefault();
      }
    }, { capture: true });
  })();
  </script>
  <?php endif; ?>
  <!-- anti-copy-guard-end -->
</body>
</html>
