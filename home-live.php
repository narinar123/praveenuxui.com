<?php
(static function (): void {
    $dbPath = __DIR__ . '/data/app.sqlite';
    if (!is_file($dbPath)) return;

    try {
        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Throwable $e) {
        return;
    }

    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
    $projects = [];
    if (in_array('projects', $tables, true)) {
        $projects = $pdo->query("SELECT * FROM projects ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
    }

    $articles = [];
    $artTable = null;
    foreach (['posts', 'articles', 'blog_posts'] as $cand) {
        if (in_array($cand, $tables, true)) { $artTable = $cand; break; }
    }
    if ($artTable !== null) {
        $cols = array_column($pdo->query("PRAGMA table_info({$artTable})")->fetchAll(PDO::FETCH_ASSOC), 'name');
        $where = in_array('status', $cols, true) ? "WHERE status = 'published' OR status IS NULL OR status = ''" : '';
        $articles = $pdo->query("SELECT * FROM {$artTable} {$where} ORDER BY id DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
    }

    if (!$projects && !$articles) return;

    $articleSrc = is_file(__DIR__ . '/article.php') ? (string)file_get_contents(__DIR__ . '/article.php') : '';
    $useSlug = (strpos($articleSrc, 'slug') !== false);
    $e = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<style id="home-live-bento">
  .hl-section {
    padding: 0 0 28px;
    position: relative;
    z-index: 2;
  }
  .hl-card {
    --hl-bg: #FFFFFF;
    --hl-item: #F8F9FB;
    --hl-border: #E5E7EB;
    --hl-item-border: #EAECF0;
    --hl-text: #1A1F2C;
    --hl-muted: #576076;
    --hl-accent: #4770FF;
    --hl-pill-bg: #EEF2FF;
    --hl-pill-text: #3B5BDB;
    background: var(--hl-bg);
    border: 1px solid var(--hl-border);
    border-radius: 16px;
    padding: 28px;
    margin-top: 24px;
    box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
  }
  body.dark-theme .hl-card,
  .dark-theme .hl-card {
    --hl-bg: #141417;
    --hl-item: #09090B;
    --hl-border: #27272A;
    --hl-item-border: #27272A;
    --hl-text: #F4F4F5;
    --hl-muted: #A1A1AA;
    --hl-accent: #FF5722;
    --hl-pill-bg: rgba(255, 87, 34, 0.14);
    --hl-pill-text: #FF784E;
    box-shadow: none;
  }
  .hl-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
  }
  .hl-title {
    margin: 0;
    font-size: 22px;
    font-weight: 600;
    line-height: 1.3;
    color: var(--hl-text) !important;
  }
  .hl-all {
    font-size: 14px;
    font-weight: 500;
    color: var(--hl-accent) !important;
    text-decoration: none;
    white-space: nowrap;
  }
  .hl-all:hover { text-decoration: underline; }
  .hl-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    width: 100%;
  }
  .hl-grid.hl-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .hl-grid.hl-cols-1 { grid-template-columns: 1fr; }
  .hl-item {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 12px;
    background: var(--hl-item);
    border: 1px solid var(--hl-item-border);
    border-radius: 12px;
    padding: 20px;
    text-decoration: none;
    color: var(--hl-text);
    transition: border-color 0.2s ease, transform 0.2s ease;
  }
  .hl-item:hover {
    border-color: var(--hl-accent);
    transform: translateY(-2px);
  }
  .hl-thumb {
    width: 100%;
    aspect-ratio: 16 / 10;
    object-fit: cover;
    border-radius: 8px;
    display: block;
    margin-bottom: 4px;
    border: 1px solid var(--hl-item-border);
  }
  .hl-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 12px;
    color: var(--hl-muted);
  }
  .hl-pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    background: var(--hl-pill-bg);
    color: var(--hl-pill-text);
  }
  .hl-item-title {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.35;
    color: var(--hl-text) !important;
  }
  .hl-item-desc {
    margin: 0;
    font-size: 14px;
    line-height: 1.55;
    color: var(--hl-muted);
  }
  .hl-cta {
    font-size: 13px;
    font-weight: 600;
    color: var(--hl-accent) !important;
    margin-top: 4px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .hl-featured {
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: 24px;
  }
  .hl-featured-body {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .hl-featured-cta {
    flex-shrink: 0;
    padding: 10px 18px;
    border-radius: 10px;
    border: 1px solid var(--hl-border);
    background: var(--hl-bg);
    font-size: 13px;
    font-weight: 600;
    color: var(--hl-accent) !important;
    white-space: nowrap;
  }
  @media (max-width: 991px) {
    .hl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .hl-grid.hl-cols-1 { grid-template-columns: 1fr; }
  }
  @media (max-width: 640px) {
    .hl-card { padding: 20px; }
    .hl-grid, .hl-grid.hl-cols-2 { grid-template-columns: 1fr; }
    .hl-featured { flex-direction: column; align-items: flex-start; gap: 16px; }
  }
</style>

<section class="hl-section">
  <div class="container">
    <?php if ($projects): ?>
    <div class="hl-card">
      <div class="hl-head">
        <h2 class="hl-title">Latest Projects</h2>
        <a class="hl-all" href="portfolio">View all &rarr;</a>
      </div>
      <div class="hl-grid<?php echo count($projects) < 3 ? ' hl-cols-' . count($projects) : ''; ?>">
        <?php foreach ($projects as $p):
            $img = ltrim((string)($p['image'] ?? ''), '/');
            $hasImg = ($img !== '' && is_file(__DIR__ . '/' . $img));
            $rawUrl = trim((string)($p['url'] ?? ''));
            $href = ($rawUrl !== '' && $rawUrl !== '#' && preg_match('#^(https?://|/)#i', $rawUrl)) ? $rawUrl : 'portfolio';
            $ext = preg_match('#^https?://#i', $href);
            $cat = trim((string)($p['category'] ?? 'UX/UI')) ?: 'UX/UI';
            $year = trim((string)($p['year'] ?? '2026')) ?: '2026';
            $sum = trim((string)($p['summary'] ?? ''));
        ?>
        <a class="hl-item" href="<?php echo $e($href); ?>"<?php echo $ext ? ' target="_blank" rel="noopener"' : ''; ?>>
          <div>
            <?php if ($hasImg): ?>
            <img class="hl-thumb" loading="lazy" src="<?php echo $e($img); ?>" alt="<?php echo $e($p['title'] ?? 'Project'); ?>">
            <?php endif; ?>
            <div class="hl-meta">
              <span class="hl-pill"><?php echo $e($cat); ?></span>
              <span><?php echo $e($year); ?></span>
            </div>
            <h3 class="hl-item-title" style="margin-top:10px"><?php echo $e($p['title'] ?? ''); ?></h3>
            <?php if ($sum !== ''): ?>
            <p class="hl-item-desc" style="margin-top:6px"><?php echo $e($sum); ?></p>
            <?php endif; ?>
          </div>
          <span class="hl-cta">Explore case study &rarr;</span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($articles):
        $aCount = count($articles);
        $isSingle = ($aCount === 1);
    ?>
    <div class="hl-card">
      <div class="hl-head">
        <h2 class="hl-title">Latest Articles</h2>
        <a class="hl-all" href="blog">View all &rarr;</a>
      </div>
      <div class="hl-grid<?php echo $aCount < 3 ? ' hl-cols-' . $aCount : ''; ?>">
        <?php foreach ($articles as $a):
            $slug = trim((string)($a['slug'] ?? ''));
            $aHref = ($useSlug && $slug !== '') ? 'article?slug=' . rawurlencode($slug) : 'article?id=' . (int)($a['id'] ?? 0);
            $aCat = trim((string)($a['category'] ?? $a['tag'] ?? 'UX Architecture')) ?: 'UX Architecture';
            $rawDate = (string)($a['published_at'] ?? $a['created_at'] ?? $a['date'] ?? '');
            $aDate = preg_match('/^(\d{4}-\d{2}-\d{2})/', $rawDate, $dm) ? $dm[1] : trim($rawDate);
            $aDesc = trim((string)($a['summary'] ?? $a['excerpt'] ?? $a['description'] ?? ''));
        ?>
        <a class="hl-item<?php echo $isSingle ? ' hl-featured' : ''; ?>" href="<?php echo $e($aHref); ?>">
          <div class="hl-featured-body">
            <div class="hl-meta" style="justify-content:flex-start">
              <span class="hl-pill"><?php echo $e($aCat); ?></span>
              <?php if ($aDate !== ''): ?><span>&middot; <?php echo $e($aDate); ?></span><?php endif; ?>
            </div>
            <h3 class="hl-item-title"><?php echo $e($a['title'] ?? ''); ?></h3>
            <?php if ($aDesc !== ''): ?>
            <p class="hl-item-desc"><?php echo $e($aDesc); ?></p>
            <?php endif; ?>
          </div>
          <span class="<?php echo $isSingle ? 'hl-featured-cta' : 'hl-cta'; ?>">Read Article &rarr;</span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php
})();
