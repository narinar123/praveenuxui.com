<?php
function get_db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $pdo = new PDO('sqlite:' . $dir . '/app.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS site_settings (
            key TEXT PRIMARY KEY,
            value TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            title TEXT NOT NULL,
            category TEXT NOT NULL DEFAULT 'UX Architecture',
            date TEXT NOT NULL,
            excerpt TEXT DEFAULT '',
            content TEXT DEFAULT '',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS projects (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            title TEXT NOT NULL,
            client TEXT DEFAULT '',
            role TEXT DEFAULT '',
            year TEXT DEFAULT '',
            category TEXT DEFAULT 'UX/UI',
            image TEXT DEFAULT '',
            summary TEXT DEFAULT '',
            url TEXT DEFAULT '',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE IF NOT EXISTS services (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT DEFAULT '',
            icon TEXT DEFAULT 'fa-layer-group',
            sort_order INTEGER DEFAULT 0
        );
        CREATE TABLE IF NOT EXISTS skills (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            category TEXT DEFAULT 'Design',
            level INTEGER DEFAULT 90
        );
        CREATE TABLE IF NOT EXISTS inquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            subject TEXT DEFAULT '',
            message TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Seed once if empty
    if ((int)$pdo->query("SELECT COUNT(*) FROM site_settings")->fetchColumn() === 0) {
        $site = json_decode(@file_get_contents($dir . '/site.json'), true) ?: [
            'name' => 'Praveen Kumar K',
            'brand' => 'PRAVEEN UXUI',
            'title' => 'Senior UX/UI Architect · AI Agentic & Generative Design Expert',
            'email' => 'praveenkumar.kanneganti@gmail.com',
            'phone' => '+918884162999',
            'location' => 'India',
            'availability' => 'Available for consulting & advisory'
        ];
        $stmt = $pdo->prepare("INSERT INTO site_settings (key, value) VALUES (?, ?)");
        foreach ($site as $k => $v) $stmt->execute([$k, (string)$v]);
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn() === 0) {
        $posts = json_decode(@file_get_contents($dir . '/posts.json'), true) ?: [
            ['slug' => 'design-systems-ai-agentic', 'title' => 'Design Systems for AI Agentic Workflows', 'category' => 'UX Architecture', 'date' => date('Y-m-d'), 'excerpt' => 'How to build clean, human-centered interfaces for agentic software.', 'content' => 'Full article content editable in /admin.']
        ];
        $stmt = $pdo->prepare("INSERT OR IGNORE INTO posts (slug, title, category, date, excerpt, content) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($posts as $p) {
            $slug = $p['slug'] ?? strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $p['title']), '-'));
            $stmt->execute([$slug, $p['title'], $p['category'] ?? 'UX Architecture', $p['date'] ?? date('Y-m-d'), $p['excerpt'] ?? '', $p['content'] ?? '']);
        }
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn() === 0) {
        $projects = json_decode(@file_get_contents($dir . '/projects.json'), true) ?: [
            ['title' => 'Enterprise Design System', 'client' => 'FinTech Platform', 'role' => 'Lead UX/UI Architect', 'year' => '2026', 'image' => 'assets/img/projects/project-1.png', 'summary' => 'Modular design system across web and mobile.', 'url' => 'https://www.praveenuxui.com/portfolio']
        ];
        $stmt = $pdo->prepare("INSERT OR IGNORE INTO projects (slug, title, client, role, year, category, image, summary, url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($projects as $pr) {
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $pr['title'] ?? 'project'), '-'));
            $stmt->execute([$slug, $pr['title'] ?? 'Project', $pr['client'] ?? '', $pr['role'] ?? '', $pr['year'] ?? '2026', 'UX/UI', $pr['image'] ?? '', $pr['summary'] ?? '', $pr['url'] ?? '']);
        }
    }

    return $pdo;
}
