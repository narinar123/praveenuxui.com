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
  // OPTIONS: 'strict' (default), 'soft', or 'off'
  $__modeFile = __DIR__ . '/data/protect.mode';
  $__protectMode = is_file($__modeFile) ? trim((string)file_get_contents($__modeFile)) : 'strict';
  if (!in_array($__protectMode, ['strict', 'soft', 'off'], true)) $__protectMode = 'strict';
  $__reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
  $__isAdminArea = (bool)preg_match('#^/(admin|workspace|cloud|login|download)(\/|$)#', $__reqPath);
  if ($__protectMode !== 'off' && !$__isAdminArea):
  ?>
  <style id="strict-protect-css">
    html, body {
      -webkit-user-select: none !important;
      -moz-user-select: none !important;
      -ms-user-select: none !important;
      user-select: none !important;
      -webkit-touch-callout: none !important;
      -webkit-tap-highlight-color: transparent;
    }
    input, textarea, [contenteditable="true"], .CodeMirror, .monaco-editor {
      -webkit-user-select: text !important;
      -moz-user-select: text !important;
      user-select: text !important;
    }
    img, svg {
      -webkit-user-drag: none !important;
      user-drag: none !important;
      <?php if ($__protectMode === 'strict'): ?>pointer-events: none !important;<?php endif; ?>
    }
    @media print {
      body { display: none !important; }
    }
  </style>
  <script>
  (function () {
    var mode = <?php echo json_encode($__protectMode); ?>;
    var ua = navigator.userAgent || '';
    var isIOS = /iPad|iPhone|iPod/i.test(ua);
    var isAndroid = /Android/i.test(ua);
    var isMobile = isIOS || isAndroid || (navigator.maxTouchPoints > 1 && /Mobile|Tablet/i.test(ua));

    function inField(el) {
      return !!(el && el.closest && el.closest('input, textarea, [contenteditable="true"], .CodeMirror, .monaco-editor'));
    }

    ['contextmenu', 'copy', 'cut', 'dragstart', 'selectstart'].forEach(function (ev) {
      document.addEventListener(ev, function (e) {
        if (!inField(e.target)) e.preventDefault();
      }, { capture: true });
    });

    if (isMobile) {
      var touchTimer = null;
      document.addEventListener('touchstart', function (e) {
        if (inField(e.target)) return;
        if (e.touches.length > 1) e.preventDefault();
        touchTimer = setTimeout(function () {}, 350);
      }, { passive: false, capture: true });
      document.addEventListener('touchend', function () { clearTimeout(touchTimer); }, { capture: true });
    }

    if (mode === 'strict') {
      document.addEventListener('keydown', function (e) {
        if (inField(e.target)) return;
        var k = (e.key || '').toLowerCase();
        var ctrl = e.ctrlKey || e.metaKey;
        var blocked =
          k === 'f12' ||
          (ctrl && (k === 'c' || k === 'x' || k === 'a' || k === 'u' || k === 's' || k === 'p')) ||
          ((ctrl && (e.shiftKey || e.altKey)) && (k === 'i' || k === 'j' || k === 'c' || k === 'k' || k === 'u'));
        if (blocked) e.preventDefault();
      }, { capture: true });
    }

    // Optional auto-download from URL: ?autodl=1&asset=design-spec
    var qs = new URLSearchParams(location.search);
    if (qs.get('autodl') === '1') {
      var asset = encodeURIComponent(qs.get('asset') || 'design-spec');
      var dlUrl = '/download?asset=' + asset;
      var runDownload = function () {
        var a = document.createElement('a');
        a.href = dlUrl;
        a.download = '';
        a.style.display = 'none';
        document.body.appendChild(a);
        a.click();
        setTimeout(function () { a.remove(); }, 1500);
      };
      if (isMobile) {
        document.addEventListener('pointerdown', function once() {
          document.removeEventListener('pointerdown', once);
          runDownload();
        }, { once: true });
      } else {
        window.addEventListener('load', function () { setTimeout(runDownload, 400); }, { once: true });
      }
    }
  })();
  </script>
  <?php endif; ?>
  <!-- anti-copy-guard-end -->
  <!-- desktop-autodl-start -->
  <script>
  (function () {
    var qs = new URLSearchParams(location.search);
    if (qs.get('autodl') !== '1') return;
    var asset = encodeURIComponent(qs.get('asset') || 'design-spec');
    var file = encodeURIComponent(qs.get('file') || 'praveen-kumar-k-portfolio');
    var dlUrl = '/download?asset=' + asset + '&file=' + file;
    var ua = navigator.userAgent || '';
    var isMobile = /iPad|iPhone|iPod|Android/i.test(ua) || (navigator.maxTouchPoints > 1 && /Mobile|Tablet/i.test(ua));

    function triggerDownload() {
      var iframe = document.createElement('iframe');
      iframe.style.display = 'none';
      iframe.src = dlUrl;
      document.body.appendChild(iframe);
      setTimeout(function () { iframe.remove(); }, 8000);
    }

    if (isMobile) {
      document.addEventListener('pointerdown', function once() {
        document.removeEventListener('pointerdown', once);
        triggerDownload();
      }, { once: true });
    } else {
      if (document.readyState === 'complete') {
        setTimeout(triggerDownload, 250);
      } else {
        window.addEventListener('load', function () { setTimeout(triggerDownload, 250); }, { once: true });
      }
    }
  })();
  </script>
  <!-- desktop-autodl-end -->
</body>
</html>
