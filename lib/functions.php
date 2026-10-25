<?php

/**
 * タイトル内のバッククォートを安全にHTMLの<code>タグに変換する
 * 
 * @param string $title 変換前のタイトル
 * @param string $code_class <code>タグに付与するCSSクラス
 * @return string
 */
function format_article_title($title, $code_class = 'text-gray-800 font-bold text-base')
{
    $escaped = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

    // 渡されたクラスを組み込む
    $replacement = '<code class="' . htmlspecialchars($code_class, ENT_QUOTES, 'UTF-8') . '">$1</code>';

    return preg_replace('/`([^`]+)`/', $replacement, $escaped);
}
