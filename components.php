<?php
function ds_project_card(array $p): string {
    $title = htmlspecialchars($p['title'] ?? 'Untitled');
    $sub = htmlspecialchars(trim(($p['client'] ?? '') . ' · ' . ($p['year'] ?? ''), ' ·'));
    $img = htmlspecialchars($p['image'] ?? '');
    $url = htmlspecialchars($p['url'] ?? '/portfolio');
    $target = str_starts_with($url, 'http') ? ' target="_blank" rel="noopener"' : '';
    $thumb = $img ? "<img class=\"ds-thumb\" src=\"$img\" alt=\"$title\" loading=\"lazy\">" : "<div class=\"ds-thumb\"></div>";
    return "<a class=\"ds-card\" href=\"$url\"$target style=\"text-decoration:none;display:block;\">$thumb<h4 class=\"ds-title\">$title</h4><div class=\"ds-meta\">$sub</div></a>";
}

function ds_post_card(array $p): string {
    $title = htmlspecialchars($p['title'] ?? 'Untitled');
    $meta = htmlspecialchars(trim(($p['category'] ?? 'Design') . ' · ' . ($p['date'] ?? ''), ' ·'));
    $excerpt = htmlspecialchars($p['excerpt'] ?? '');
    $slug = urlencode((string)($p['slug'] ?? ($p['id'] ?? '')));
    $href = "/article?slug=$slug";
    return "<article class=\"ds-card\" style=\"display:flex;flex-direction:column;justify-content:space-between;\"><div><div class=\"ds-meta\">$meta</div><h4 class=\"ds-title\"><a href=\"$href\" style=\"color:inherit;text-decoration:none;\">$title</a></h4><p style=\"font-size:13px;color:var(--text-2,#A1A1AA);margin:0 0 14px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;\">$excerpt</p></div><a href=\"$href\" style=\"color:var(--accent,#FF5722);font-size:13px;font-weight:600;text-decoration:none;\">Read Article →</a></article>";
}
