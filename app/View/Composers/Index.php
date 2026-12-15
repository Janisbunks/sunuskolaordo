<?php

namespace App\View\Composers;

use Illuminate\Support\Collection;
use Roots\Acorn\View\Composer;

/**
 * Raksti listing (blog page + category/tag/date archives that fall back to index).
 */
class Index extends Composer
{
    protected static $views = [
        'index',
    ];

    public function with()
    {
        return [
            'articles' => $this->articles(),
            'pagination' => $this->pagination(),
        ];
    }

    protected function articles(): Collection
    {
        global $wp_query;

        return collect($wp_query->posts ?? [])
            ->filter(fn ($post) => $post instanceof \WP_Post)
            ->map(fn ($post) => FrontPage::article($post))
            ->values();
    }

    /**
     * @return array<int, string> paginate_links() items (empty on a single page).
     */
    protected function pagination(): array
    {
        return paginate_links([
            'type' => 'array',
            'mid_size' => 1,
            'prev_text' => 'Iepriekšējā',
            'next_text' => 'Nākamā',
        ]) ?: [];
    }
}
