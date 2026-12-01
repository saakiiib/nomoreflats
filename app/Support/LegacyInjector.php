<?php

namespace App\Support;

use App\Models\ServicePage;
use App\Support\AreaData;

class LegacyInjector
{
    private const SERVICE_START = '<!-- SERVICES_DYNAMIC_START -->';
    private const SERVICE_END = '<!-- SERVICES_DYNAMIC_END -->';
    private const CHIPS_START = '<!-- AREAS_CHIPS_START -->';
    private const CHIPS_END = '<!-- AREAS_CHIPS_END -->';
    private const MASTER_START = '<!-- AREAS_MASTER_START -->';
    private const MASTER_END = '<!-- AREAS_MASTER_END -->';
    private const POSTCODES_START = '<!-- AREAS_POSTCODES_START -->';
    private const POSTCODES_END = '<!-- AREAS_POSTCODES_END -->';

    public static function footerServiceLinks(): string
    {
        try {
            $services = ServicePage::where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->get();
        } catch (\Throwable $e) {
            return '';
        }

        $links = '';
        foreach ($services as $service) {
            $links .= '<a href="/service/' . e($service->slug) . '">' . e($service->title) . '</a>';
        }

        return $links;
    }

    public static function serviceGrid($services = null): string
    {
        try {
            if ($services === null) {
                $services = ServicePage::where('is_active', true)
                    ->orderBy('sort_order')->orderBy('id')->get();
            }
        } catch (\Throwable $e) {
            return '';
        }

        if ($services->isEmpty()) {
            return '';
        }

        $html = '<div class="service-grid">';
        foreach ($services as $service) {
            $image = $service->image;
            if (!$image) {
                $image = 'assets/placeholders/' . $service->slug . '.svg';
            }
            if (!str_starts_with($image, 'http') && !str_starts_with($image, '/')) {
                $image = '/' . ltrim($image, '/');
            }

            $html .= '<article class="service-card service-card-photo reveal" style="background-image:url(\'' . e($image) . '\')">'
                . '<a class="service-card-link" href="/service/' . e($service->slug) . '" aria-label="' . e($service->title) . '">'
                . '<div class="service-card-shade">'
                . '<h3>' . e($service->title) . '</h3>'
                . '<p>' . nl2br(e($service->short_description)) . '</p>'
                . '<span class="service-card-more">View service →</span>'
                . '</div></a></article>';
        }

        return $html . '</div>';
    }

    public static function injectServices(string $html): string
    {
        $start = strpos($html, self::SERVICE_START);
        $end = strpos($html, self::SERVICE_END);
        if ($start === false || $end === false) {
            return $html;
        }

        $grid = self::serviceGrid();
        if ($grid === '') {
            return $html;
        }

        return substr($html, 0, $start + strlen(self::SERVICE_START))
            . "\n" . $grid . "\n"
            . substr($html, $end);
    }

    public static function injectFooterServices(string $html): string
    {
        try {
            $services = ServicePage::where('is_active', true)
                ->orderBy('sort_order')->orderBy('id')->get();
        } catch (\Throwable $e) {
            return $html;
        }
        if ($services->isEmpty()) {
            return $html;
        }

        $links = '';
        foreach ($services as $service) {
            $links .= '<a href="/service/' . e($service->slug) . '">' . e($service->title) . '</a>';
        }

        return preg_replace(
            '~<div><h3>Our Services</h3>.*?</div>~s',
            '<div><h3>Our Services</h3>' . $links . '</div>',
            $html,
            1
        ) ?? $html;
    }

    public static function footerAreaLinks(): string
    {
        return AreaData::footerHtml();
    }

    /** All 14 areas in the footer, split into two even columns of 7. */
    public static function injectFooterAreas(string $html): string
    {
        return preg_replace_callback(
            '~<div><h3>Areas Covered</h3>.*?</div>~s',
            fn () => AreaData::footerHtml(),
            $html,
            1
        ) ?? $html;
    }

    /** Replace the old 8-town mentions in copy and structured data with all 14. */
    public static function injectAreaMentions(string $html): string
    {
        $withoutChesterfield = AreaData::names();
        array_shift($withoutChesterfield);
        $lastWithout = array_pop($withoutChesterfield);
        $shortList = implode(', ', $withoutChesterfield) . ' and ' . $lastWithout;

        $oldShortList = 'Sheffield, Dronfield, Nottingham, Derby, Mansfield, Matlock and Buxton';
        $html = str_replace($oldShortList, $shortList, $html);

        $fullCommaList = implode(', ', AreaData::names());
        $oldEightList = 'Chesterfield, Sheffield, Dronfield, Nottingham, Derby, Mansfield, Matlock, Buxton';
        $html = str_replace($oldEightList . ' and surrounding areas.', $fullCommaList . ' and surrounding areas.', $html);
        $html = str_replace($oldEightList . ' and surrounding areas', $fullCommaList . ' and surrounding areas', $html);

        $jsonNames = [];
        foreach (AreaData::names() as $name) {
            $jsonNames[] = json_encode($name, JSON_UNESCAPED_SLASHES);
        }
        $html = preg_replace_callback(
            '~"areaServed"\s*:\s*\[[^\]]*\]~s',
            fn () => '"areaServed":[' . implode(',', $jsonNames) . ']',
            $html
        ) ?? $html;

        // Inline copy in the homepage hero, callout and CTA.
        $html = str_replace('<!-- AREA_NAMES -->', e(AreaData::nameList()), $html);
        $html = str_replace('<!-- AREA_NAMES_NO_BASE -->', e(AreaData::nameListExcluding('Chesterfield')), $html);

        return $html;
    }

    /** Fill the area lists on the homepage from the landing_pages table. */
    public static function injectAreaBlocks(string $html): string
    {
        $blocks = [
            [self::CHIPS_START, self::CHIPS_END, '<div class="coverage-locations">' . AreaData::locationChipsHtml() . '</div>'],
            [self::MASTER_START, self::MASTER_END, '<div class="area-master-grid">' . AreaData::masterCardsHtml() . '</div>'],
            [self::POSTCODES_START, self::POSTCODES_END, '<div class="postcode-master-list">' . AreaData::postcodeListHtml() . '</div>'],
        ];

        foreach ($blocks as [$start, $end, $content]) {
            $html = self::replaceBetween($html, $start, $end, $content);
        }
        return $html;
    }

    private static function replaceBetween(string $html, string $start, string $end, string $content): string
    {
        $from = strpos($html, $start);
        $to = strpos($html, $end);
        if ($from === false || $to === false || $to < $from) {
            return $html;
        }
        return substr($html, 0, $from + strlen($start))
            . $content
            . substr($html, $to);
    }

    /** The Areas We Cover page cards come from the same DB records. */
    public static function injectAreaCards(string $html): string
    {
        return preg_replace_callback(
            '~<div class="area-card-grid">.*?</div>~s',
            fn () => '<div class="area-card-grid">' . AreaData::cardsHtml() . '</div>',
            $html,
            1
        ) ?? $html;
    }

    public static function injectCta(string $html): string
    {
        if (str_contains($html, 'floating-contact-stack')) {
            return $html;
        }

        $pos = strrpos($html, '</body>');
        if ($pos === false) {
            return $html;
        }

        $tel = 'tel:' . preg_replace('/\s+/', '', (string) config('nmf.phone', '07400 799942'));
        $wa = 'https://wa.me/' . config('nmf.whatsapp', '447400799942');
        $cta = '<div class="floating-contact-stack" aria-label="Quick contact options">'
            . '<span class="floating-status">24/7 · We come to you</span>'
            . '<a class="floating-call" href="' . e($tel) . '">☎ Call now</a>'
            . '<a class="floating-whatsapp" href="' . e($wa) . '" target="_blank" rel="noopener">💬 WhatsApp</a>'
            . '</div>';

        return substr($html, 0, $pos) . $cta . substr($html, $pos);
    }

    public static function renderLegacy(string $name): string
    {
        $html = file_get_contents(resource_path('views/legacy/' . $name . '.html'));

        try {
            $html = self::injectServices($html);
            $html = self::injectFooterServices($html);
            $html = self::injectFooterAreas($html);
            $html = self::injectAreaMentions($html);
            $html = self::injectAreaBlocks($html);
            $html = self::injectAreaCards($html);
            $html = self::injectCta($html);
        } catch (\Throwable $e) {
            // Keep the static page if the database is unavailable.
        }

        return $html;
    }
}
