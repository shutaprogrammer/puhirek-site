<?php

/**
 * Article loading helpers for the Markdown-backed article series.
 *
 * Place at: public_html/lib/posts.php
 */

/**
 * Collect every article in a series directory, sorted by filename
 * (01-..., 02-..., so the serial reads in order).
 *
 * @return array<int, array{slug:string,title:string,published:string,excerpt:string}>
 */
function get_posts(string $dir): array
{
    $files = glob(rtrim($dir, '/') . '/*.md');
    if (!$files) {
        return [];
    }
    sort($files);

    $posts = [];
    foreach ($files as $file) {
        $raw = file_get_contents($file);
        if ($raw === false) {
            continue;
        }
        $posts[] = post_meta(basename($file, '.md'), $raw, $file);
    }

    return $posts;
}

/**
 * Pull title, publication date and excerpt out of a Markdown source.
 *
 * The title is the first level-1 heading. The date comes from an optional
 * `<!-- published: 2026-10-26 -->` comment anywhere in the file, falling
 * back to the file's modification time.
 */
function post_meta(string $slug, string $raw, string $file): array
{
    $title = $slug;
    if (preg_match('/^#\s+(.+)$/m', $raw, $m)) {
        $title = trim($m[1]);
    }

    if (preg_match('/<!--\s*published:\s*(\d{4}-\d{2}-\d{2})\s*-->/', $raw, $m)) {
        $published = $m[1];
    } else {
        $published = date('Y-m-d', filemtime($file) ?: time());
    }

    return [
        'slug'      => $slug,
        'title'     => $title,
        'published' => $published,
        'excerpt'   => post_excerpt($raw),
    ];
}

/**
 * First body paragraph, flattened to plain text, for meta descriptions
 * and listing summaries.
 */
function post_excerpt(string $raw, int $limit = 160): string
{
    $body = preg_replace('/<!--.*?-->/s', '', $raw);        // HTML comments
    $body = preg_replace('/^```.*?^```/ms', '', $body);     // fenced code blocks
    $body = preg_replace('/^#.*$/m', '', $body);            // headings
    $body = preg_replace('/^\s*[>\-\*]\s+/m', '', $body);   // quote / list markers
    $body = preg_replace('/^\s*\d+[\.\)]\s+/m', '', $body); // ordered list markers

    foreach (preg_split('/\R{2,}/', trim((string) $body)) as $block) {
        $text = strip_tags($block);
        $text = preg_replace('/!?\[([^\]]*)\]\([^\)]*\)/', '$1', $text); // links / images
        $text = preg_replace('/[`*_]/', '', (string) $text);
        $text = trim(preg_replace('/\s+/', ' ', (string) $text));

        if ($text !== '') {
            return mb_strimwidth($text, 0, $limit, '…', 'UTF-8');
        }
    }

    return '';
}

/**
 * Validate a slug and load the matching article.
 *
 * Returns null for anything that is not a well-formed slug, which closes
 * off path traversal before it reaches the filesystem.
 */
function load_post(string $dir, string $slug): ?array
{
    if (!preg_match('/^[a-z0-9][a-z0-9-]*$/', $slug)) {
        return null;
    }

    $file = rtrim($dir, '/') . '/' . $slug . '.md';
    if (!is_file($file)) {
        return null;
    }

    $raw = file_get_contents($file);
    if ($raw === false) {
        return null;
    }

    $post = post_meta($slug, $raw, $file);
    $post['body'] = preg_replace('/<!--\s*published:.*?-->/s', '', $raw);

    return $post;
}

/**
 * Locate an article's neighbours within the series, for prev/next links.
 *
 * @return array{prev:?array, next:?array}
 */
function post_neighbours(array $posts, string $slug): array
{
    $slugs = array_column($posts, 'slug');
    $i = array_search($slug, $slugs, true);

    if ($i === false) {
        return ['prev' => null, 'next' => null];
    }

    return [
        'prev' => $posts[$i - 1] ?? null,
        'next' => $posts[$i + 1] ?? null,
    ];
}
