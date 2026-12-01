<?php

namespace App\Support;

use App\Models\LandingPage;

/**
 * Areas come from the landing_pages table (the same records managed in admin).
 * No hardcoded area list and no per-area static pages: every link points to
 * the dynamic /{slug}.html landing page.
 */
class AreaData
{
    /** Display-only labels — this project has no DB columns for these. */
    private const META = [
        'Chesterfield' => ['county' => 'Derbyshire', 'band' => '0–5 miles', 'postcode' => 'S40–S45'],
        'Bolsover' => ['county' => 'Derbyshire', 'band' => '0–5 miles', 'postcode' => 'S44'],
        'Sheffield' => ['county' => 'South Yorkshire', 'band' => '6–15 miles', 'postcode' => 'S1–S36'],
        'Dronfield' => ['county' => 'Derbyshire', 'band' => '6–15 miles', 'postcode' => 'S18'],
        'Rotherham' => ['county' => 'South Yorkshire', 'band' => '6–15 miles', 'postcode' => 'S60–S66'],
        'Mansfield' => ['county' => 'Nottinghamshire', 'band' => '6–15 miles', 'postcode' => 'NG18–NG21'],
        'Worksop' => ['county' => 'Nottinghamshire', 'band' => '6–15 miles', 'postcode' => 'S80–S81'],
        'Alfreton' => ['county' => 'Derbyshire', 'band' => '6–15 miles', 'postcode' => 'DE55'],
        'Matlock' => ['county' => 'Derbyshire', 'band' => '15–25 miles', 'postcode' => 'DE4'],
        'Bakewell' => ['county' => 'Derbyshire', 'band' => '15–25 miles', 'postcode' => 'DE45'],
        'Buxton' => ['county' => 'Derbyshire', 'band' => '15–25 miles', 'postcode' => 'SK17'],
        'Derby' => ['county' => 'Derbyshire', 'band' => '15–25 miles', 'postcode' => 'DE1–DE73'],
        'Nottingham' => ['county' => 'Nottinghamshire', 'band' => '15–25 miles', 'postcode' => 'NG1–NG16'],
        'Doncaster' => ['county' => 'South Yorkshire', 'band' => '15–25 miles', 'postcode' => 'DN1–DN12'],
    ];

    /** Display order only — the areas themselves still come from the DB. */
    private const ORDER = [
        'Chesterfield', 'Sheffield', 'Dronfield', 'Rotherham', 'Mansfield', 'Worksop', 'Matlock',
        'Bakewell', 'Buxton', 'Derby', 'Nottingham', 'Doncaster', 'Bolsover', 'Alfreton',
    ];

    public static function areas(): array
    {
        try {
            $pages = LandingPage::where('is_active', true)->orderBy('id')->get();
        } catch (\Throwable $e) {
            $pages = [];
        }

        $areas = [];
        foreach ($pages as $page) {
            $meta = self::META[$page->city] ?? [];
            $areas[] = [
                'name' => $page->city,
                'slug' => $page->slug,
                'url' => '/' . $page->slug . '.html',
                'blurb' => $page->intro ?: '24/7 mobile tyre fitting, puncture repair and roadside tyre replacement available across ' . $page->city . ' and nearby areas.',
                'county' => $meta['county'] ?? 'Our service area',
                'band' => $meta['band'] ?? 'Within our 25-mile radius',
                'postcode' => $meta['postcode'] ?? ($page->callout_note ?: ''),
            ];
        }

        if (!$areas) {
            foreach (self::ORDER as $city) {
                $slug = 'mobile-tyre-fitting-' . strtolower($city);
                $meta = self::META[$city] ?? [];
                $areas[] = [
                    'name' => $city,
                    'slug' => $slug,
                    'url' => '/' . $slug . '.html',
                    'blurb' => '24/7 mobile tyre fitting, puncture repair and roadside tyre replacement available across ' . $city . ' and nearby areas.',
                    'county' => $meta['county'] ?? 'Our service area',
                    'band' => $meta['band'] ?? 'Within our 25-mile radius',
                    'postcode' => $meta['postcode'] ?? '',
                ];
            }
        }

        $order = array_flip(self::ORDER);
        usort($areas, function ($a, $b) use ($order) {
            $rankA = $order[$a['name']] ?? PHP_INT_MAX;
            $rankB = $order[$b['name']] ?? PHP_INT_MAX;
            return $rankA <=> $rankB;
        });

        return $areas;
    }

    public static function names(): array
    {
        return array_column(self::areas(), 'name');
    }

    /** e.g. "Chesterfield, Sheffield, ... , Doncaster, Bolsover and Alfreton" */
    public static function nameList(): string
    {
        $names = self::names();
        if (count($names) < 2) {
            return implode(', ', $names);
        }
        $last = array_pop($names);
        return implode(', ', $names) . ' and ' . $last;
    }

    /** Same list, without the base town — used after "Based in Chesterfield and covering ...". */
    public static function nameListExcluding(string $name): string
    {
        $names = array_values(array_filter(self::names(), fn ($n) => strcasecmp($n, $name) !== 0));
        if (count($names) < 2) {
            return implode(', ', $names);
        }
        $last = array_pop($names);
        return implode(', ', $names) . ' and ' . $last;
    }

    /** Footer: split the DB-driven areas into two even columns. */
    public static function footerHtml(): string
    {
        $areas = self::areas();
        $chunks = array_chunk($areas, (int) ceil(count($areas) / 2));
        $html = '<div class="footer-areas-group">';
        foreach ($chunks as $index => $chunk) {
            $html .= '<div>' . ($index === 0
                ? '<h3>Areas Covered</h3>'
                : '<h3 class="footer-areas-spacer" aria-hidden="true">&nbsp;</h3>');
            foreach ($chunk as $area) {
                $html .= '<a href="' . e($area['url']) . '">' . e($area['name']) . '</a>';
            }
            $html .= '</div>';
        }
        return $html . '</div>';
    }

    /** Cards on the Areas We Cover page. */
    public static function cardsHtml(): string
    {
        $html = '';
        foreach (self::areas() as $area) {
            $name = e($area['name']);
            $html .= '<article class="area-card reveal"><span>📍</span><h3>' . $name . '</h3>'
                . '<p>' . e($area['blurb']) . '</p>'
                . '<a class="btn btn-outline" href="' . e($area['url']) . '">View ' . $name . '</a></article>';
        }
        return $html;
    }

    /** "We Come To You" chips on the homepage. */
    public static function locationChipsHtml(): string
    {
        $html = '';
        foreach (self::areas() as $area) {
            $postcode = $area['postcode'] ? ' <small>' . e($area['postcode']) . '</small>' : '';
            $html .= '<a href="' . e($area['url']) . '"><span class="location-icon">📍</span>'
                . e($area['name']) . $postcode . '</a>';
        }
        return $html;
    }

    /** Detailed area cards further down the homepage (clickable). */
    public static function masterCardsHtml(): string
    {
        $html = '';
        foreach (self::areas() as $area) {
            $postcode = $area['postcode'] ? '<div class="area-master-postcode">Postcodes: ' . e($area['postcode']) . '</div>' : '';
            $html .= '<a class="area-master-card reveal" href="' . e($area['url']) . '"><div class="area-master-meta">'
                . e($area['county']) . ' · ' . e($area['band']) . '</div><h3>' . e($area['name']) . '</h3>'
                . '<p>' . e($area['blurb']) . '</p>' . $postcode
                . '<span class="area-master-link">View ' . e($area['name']) . ' →</span></a>';
        }
        return $html;
    }

    /** Postcode chips on the homepage. */
    public static function postcodeListHtml(): string
    {
        $html = '';
        foreach (array_unique(array_filter(array_column(self::areas(), 'postcode'))) as $postcode) {
            $html .= '<span>' . e($postcode) . '</span>';
        }
        return $html;
    }
}
