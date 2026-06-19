<?php

/**
 * Renders an HTML link card for a given URL and title.
 * The output is properly escaped to prevent XSS.
 *
 * @param string $url   The target URL.
 * @param string $title The display title (will be escaped).
 * @return string The generated HTML block.
 */
function render_link_card(string $url, string $title): string
{
    $safeUrl   = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Example data: using the provided URL and keyword as sample content
    $defaultDescription = 'Explore the world of ' . htmlspecialchars('爱游戏', ENT_QUOTES | ENT_HTML5, 'UTF-8') . ' games and more.';

    $html = <<<HTML
<div class="link-card">
    <a href="{$safeUrl}" target="_blank" rel="noopener noreferrer" class="link-card-link">
        <span class="link-card-title">{$safeTitle}</span>
        <span class="link-card-description">{$defaultDescription}</span>
        <span class="link-card-url">{$safeUrl}</span>
    </a>
</div>
HTML;

    return $html;
}

/**
 * Returns a sample link card configuration array.
 * This can be used to generate multiple cards from a data source.
 *
 * @return array<int, array{url: string, title: string}>
 */
function get_sample_link_cards(): array
{
    return [
        [
            'url'   => 'https://main-aigames.com',
            'title' => '爱游戏 - Main AI Games',
        ],
        [
            'url'   => 'https://main-aigames.com/about',
            'title' => '关于爱游戏',
        ],
        [
            'url'   => 'https://main-aigames.com/games',
            'title' => '游戏列表',
        ],
    ];
}

/**
 * Renders a collection of link cards from an array of data.
 *
 * @param array<int, array{url: string, title: string}> $cards
 * @return string Concatenated HTML of all cards.
 */
function render_link_cards(array $cards): string
{
    $output = '';
    foreach ($cards as $card) {
        $output .= render_link_card($card['url'], $card['title']);
    }
    return $output;
}

// --- Example usage (can be removed or kept for testing) ---
// $sampleCards = get_sample_link_cards();
// echo render_link_cards($sampleCards);