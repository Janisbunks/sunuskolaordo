<?php

namespace App\View\Composers;

use Illuminate\Support\Collection;
use Roots\Acorn\View\Composer;

class FrontPage extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'sections.front-page.tuvakas-nodarbibas',
        'sections.front-page.nodarbibas',
        'sections.front-page.raksti',
        'sections.front-page.atsauksmes',
        'sections.kontakt-sekcija',
    ];

    /**
     * Latvian 3-letter month abbreviations for the date tile.
     */
    protected const MONTHS = ['JAN', 'FEB', 'MAR', 'APR', 'MAI', 'JŪN', 'JŪL', 'AUG', 'SEP', 'OKT', 'NOV', 'DEC'];

    /**
     * Latvian month names (genitive) for article dates, e.g. "3. februāris 2025".
     */
    protected const MONTH_NAMES = ['janvāris', 'februāris', 'marts', 'aprīlis', 'maijs', 'jūnijs', 'jūlijs', 'augusts', 'septembris', 'oktobris', 'novembris', 'decembris'];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return match ($this->view->name()) {
            'sections.front-page.tuvakas-nodarbibas' => ['groups' => self::groups(limit: 3)],
            'sections.front-page.nodarbibas' => ['classes' => $this->classes()],
            'sections.front-page.raksti' => ['articles' => $this->articles(), 'articlesUrl' => $this->articlesUrl()],
            'sections.front-page.atsauksmes' => ['reviews' => $this->reviews()],
            'sections.kontakt-sekcija' => [
                'classSlugs' => $this->classSlugs(),
                'currentClass' => is_singular('nodarbibas') ? get_post_field('post_name', get_queried_object_id()) : null,
            ],
            default => [],
        };
    }

    /**
     * Upcoming groups (Options → "Tuvākās nodarbības"): past ones hidden, soonest first.
     * Homepage: 3 soonest across all classes. Class page: all groups of that class.
     */
    public static function groups(?int $classId = null, ?int $limit = null): Collection
    {
        $rows = get_field('tuvakas_grupas', 'option')['grupa'] ?? [];
        $today = current_time('Y-m-d');

        return collect($rows ?: [])
            ->filter(fn ($row) => ! empty($row['start_date']) && ! empty($row['nodarbiba']) && $row['start_date'] >= $today)
            ->filter(fn ($row) => $classId === null || (int) $row['nodarbiba'] === $classId)
            ->filter(fn ($row) => get_post_status($row['nodarbiba']) === 'publish')
            ->sortBy('start_date')
            ->when($limit, fn ($groups) => $groups->take($limit))
            ->map(function ($row) {
                $date = \DateTimeImmutable::createFromFormat('Y-m-d', $row['start_date']);
                $total = (int) ($row['spots_total'] ?? 0);
                $left = max(0, $total - (int) ($row['spots_taken'] ?? 0));

                $status = match (true) {
                    $total === 0 => null,
                    $left === 0 => 'full',
                    $left <= 2 => 'last',
                    default => 'free',
                };

                return (object) [
                    'title' => self::classTitle($row['nodarbiba']),
                    'url' => get_permalink($row['nodarbiba']),
                    'day' => $date->format('j'),
                    'month' => self::MONTHS[(int) $date->format('n') - 1],
                    'schedule' => collect([$row['weekday'] ?? null, $row['time'] ?? null])->filter()->implode(' · '),
                    'location' => $row['location'] ?? '',
                    'left' => $left,
                    'status' => $status,
                    'applyUrl' => home_url('/?nodarbiba=' . get_post_field('post_name', $row['nodarbiba']) . '#kontakti'),
                ];
            })
            ->values();
    }

    /**
     * Class cards for "Nodarbību piedāvājums".
     */
    public function classes(): Collection
    {
        $posts = get_posts([
            'post_type' => 'nodarbibas',
            'posts_per_page' => -1,
            'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
        ]);

        return collect($posts)->map(fn ($post) => (object) [
            'title' => self::classTitle($post->ID),
            'url' => get_permalink($post),
            'description' => get_field('description', $post->ID),
            'icon' => get_field('svg', $post->ID),
            'facts' => collect(get_field('facts', $post->ID) ?: [])
                ->filter(fn ($fact) => ! empty($fact['label']) || ! empty($fact['value']))
                ->values(),
        ]);
    }

    /**
     * Three latest posts.
     */
    public function articles(): Collection
    {
        $posts = get_posts([
            'post_type' => 'post',
            'posts_per_page' => 3,
        ]);

        return collect($posts)->map(fn ($post) => self::article($post));
    }

    /**
     * Card data for one post (homepage "Jaunākie raksti" + the Raksti listing).
     */
    public static function article(\WP_Post $post): object
    {
        $time = get_post_timestamp($post);

        return (object) [
            'title' => get_the_title($post),
            'url' => get_permalink($post),
            'date' => sprintf('%d. %s %d', wp_date('j', $time), self::MONTH_NAMES[(int) wp_date('n', $time) - 1], wp_date('Y', $time)),
            'excerpt' => wp_trim_words(get_the_excerpt($post), 22, '…'),
            'thumbnailId' => get_post_thumbnail_id($post),
        ];
    }

    /**
     * URL of the posts page ("Raksti").
     */
    public function articlesUrl(): string
    {
        $page = (int) get_option('page_for_posts');

        return $page ? get_permalink($page) : home_url('/');
    }

    /**
     * Reviews: first paragraph is the headline, the rest is the body.
     */
    public function reviews(): Collection
    {
        $rows = get_field('atsauksmes', 'option')['atsauksme_single'] ?? [];

        return collect($rows ?: [])->map(function ($row) {
            preg_match_all('/<p[^>]*>(.*?)<\/p>/s', $row['description'] ?? '', $matches);
            $paragraphs = collect($matches[1])->map(fn ($p) => trim($p))->filter()->values();

            if ($paragraphs->isEmpty()) {
                $paragraphs = collect([trim(wp_strip_all_tags($row['description'] ?? ''))])->filter();
            }

            return (object) [
                'headline' => $paragraphs->count() > 1 ? $paragraphs->first() : null,
                'body' => $paragraphs->count() > 1 ? $paragraphs->slice(1)->values() : $paragraphs,
            ];
        })->filter(fn ($review) => $review->body->isNotEmpty())->values();
    }

    /**
     * Class slug => title, used to preselect "Vēlamā nodarbība" from ?nodarbiba=<slug>.
     */
    public function classSlugs(): array
    {
        return collect(get_posts(['post_type' => 'nodarbibas', 'posts_per_page' => -1]))
            ->mapWithKeys(fn ($post) => [$post->post_name => html_entity_decode(self::classTitle($post->ID))])
            ->all();
    }

    /**
     * Short class title for cards and the form, falling back to the post title.
     */
    public static function classTitle(int $postId): string
    {
        return trim((string) get_field('short_title', $postId)) ?: get_the_title($postId);
    }
}
