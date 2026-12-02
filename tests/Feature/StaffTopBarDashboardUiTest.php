<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * The staff screen sweep of 2026-11-18 (1440px and 390px): the top bar's
 * search and the Dashboard, each finding pinned so it cannot come back.
 */
class StaffTopBarDashboardUiTest extends TestCase
{
    private function source(string $path): string
    {
        return file_get_contents(base_path($path));
    }

    /**
     * #9, #31: the search box leaves about 165px for its placeholder (w-64,
     * beside the icon and the "/" chip), and "Search residents, requests,
     * barangays..." read "Search residents, reques" on every staff page.
     */
    public function test_the_staff_search_placeholder_fits_its_box(): void
    {
        $bar = $this->source('resources/views/components/admin/topbar.blade.php');
        $this->assertSame(1, preg_match('/<x-ui\.global-search :config="\$searchConfig" placeholder-en="([^"]+)"/', $bar, $m));
        $this->assertStringNotContainsString('barangays...', $m[1]);
        // Camalig design (Dec 2026): no subtitle under the title, so the box
        // grows with the screen (300px at xl, 340px at 2xl) and the design's
        // "Search residents, requests, etc." fits; below xl it may cut.
        $this->assertLessThanOrEqual(32, mb_strlen($m[1]), 'about 34 characters fill the 300px box at 14px: "'.$m[1].'"');
        $this->assertStringContainsString('width="w-56 lg:w-60 xl:w-[300px] 2xl:w-[340px]"', substr($bar, strpos($bar, '<x-ui.global-search'), 200));
    }

    /** #17, #23, #26: Recent activity named the module by its raw audit key, "user_management · IO-901". */
    public function test_recent_activity_names_the_module_in_words(): void
    {
        $view = $this->source('resources/views/admin/dashboard.blade.php');
        // The card is one component for every view (18 Nov); the names stay on the page's x-data.
        $card = $this->source('resources/views/components/admin/dashboards/activity.blade.php');
        $this->assertStringNotContainsString("(activity.module || '')", $view.$card);
        // Camalig design (Dec 2026): the module in its own column, in words.
        $this->assertStringContainsString('x-text="moduleLabel(activity.module)"', $card);
        foreach (["user_management: 'User Management'", "communications: 'Balita'", "constituents: 'Constituents'", "dokyu: 'Dokyu'"] as $name) {
            $this->assertStringContainsString($name, $view);
        }
        $this->assertStringNotContainsString('font-mono text-xs text-brand-600 mt-0.5 break-all', $view.$card, 'words, not a code');
    }

    /** #36: at 390px the office picker, as wide as its longest name, ran off the card and the screen. */
    public function test_the_office_picker_stays_inside_the_card_on_a_phone(): void
    {
        $view = $this->source('resources/views/components/admin/dashboards/department.blade.php');
        // Camalig design (Dec 2026): the picker fills its toolbar column
        // (.dash-dd: width 100%, min-width 0, an ellipsis), and the columns
        // stack below 640px.
        $this->assertSame(1, preg_match('/<select id="dept-office"[^>]*class="([^"]+)"/', $view, $m));
        $this->assertSame('dash-dd', $m[1]);
        $css = $this->source('resources/css/app.css');
        $this->assertStringContainsString('appearance: none; -webkit-appearance: none; width: 100%; min-width: 0;', $css);
        $this->assertStringContainsString('text-overflow: ellipsis; white-space: nowrap; overflow: hidden;', $css);
        $this->assertStringContainsString("@media (max-width: 640px) {\n    .dash-tb { grid-template-columns: 1fr; }", $css);
    }
}
