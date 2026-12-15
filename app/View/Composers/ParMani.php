<?php

namespace App\View\Composers;

use Illuminate\Support\Collection;
use Roots\Acorn\View\Composer;

class ParMani extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        'sections.par-mani.*',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        $pageId = get_queried_object_id();

        return [
            'story' => (object) [
                'heading' => get_field('intro_heading', $pageId),
                'intro' => get_field('intro_text', $pageId),
                'quote' => get_field('quote', $pageId),
                'pathHeading' => get_field('path_heading', $pageId),
                'path' => get_field('path_text', $pageId),
                'methodHeading' => get_field('method_heading', $pageId),
                'method' => get_field('method_text', $pageId),
            ],
            'certificates' => $this->certificates(),
        ];
    }

    /**
     * Certificates from Options: file URL, preview image and "Type · Year" line.
     */
    public function certificates(): Collection
    {
        $rows = get_field('sertifikati', 'option')['sertifikats'] ?? [];

        return collect($rows ?: [])
            ->filter(fn ($row) => ! empty($row['file']['url']))
            ->map(function ($row) {
                $file = $row['file'];
                $isPdf = ($file['mime_type'] ?? '') === 'application/pdf';
                $previewId = $isPdf ? ($row['thumbnail'] ?? null) : ($file['ID'] ?? null);
                $preview = $previewId ? wp_get_attachment_image_src($previewId, 'medium_large') : null;

                return (object) [
                    'title' => $row['title'] ?? '',
                    'meta' => collect([$row['type'] ?? null, $row['year'] ?? null])->filter()->implode(' · '),
                    'organiser' => $row['organiser'] ?? '',
                    'url' => $file['url'],
                    'isPdf' => $isPdf,
                    'preview' => $preview ? $preview[0] : null,
                    'lightbox' => [
                        'url' => $file['url'],
                        'title' => html_entity_decode($row['title'] ?? ''),
                        'pdf' => $isPdf,
                    ],
                ];
            })
            ->values();
    }

    /**
     * Latvian count label: "1 dokuments", "8 dokumenti", "21 dokuments".
     */
    public static function documentsLabel(int $count): string
    {
        $singular = $count % 10 === 1 && $count % 100 !== 11;

        return $count . ' ' . ($singular ? 'dokuments' : 'dokumenti');
    }
}
