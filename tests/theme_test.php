<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Lexa theme.
 *
 * Tests for the theme configuration and the parts which depend on Moodle core / Boost Union APIs.
 *
 * @package    theme_lexa
 * @copyright  2026 Thomas Winkler
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.
 */

namespace theme_lexa;

/**
 * Theme tests for the Lexa theme.
 *
 * @group theme_lexa
 * @covers \theme_lexa\output\navigation\primary
 */
final class theme_test extends \advanced_testcase {
    /**
     * Set up.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest(true);
        set_config('theme', 'lexa');
    }

    /**
     * Test the theme config.
     */
    public function test_theme_config(): void {
        $theme = \core\output\theme_config::load('lexa');

        $this->assertSame('lexa', $theme->name);
        $this->assertSame(['boost_union', 'boost'], $theme->parents);
        $this->assertSame('theme_overridden_renderer_factory', $theme->rendererfactory);

        foreach (['frontpage', 'coursecategory', 'mydashboard'] as $layout) {
            $this->assertContains('landing', $theme->layouts[$layout]['regions'], $layout);
        }
        $this->assertNotContains('landing', $theme->layouts['course']['regions']);

        // All block regions need a language string.
        foreach ($theme->get_all_block_regions() as $region => $name) {
            $this->assertNotEmpty($name, $region);
        }
        $this->assertDebuggingNotCalled();
    }

    /**
     * Test that the SCSS callbacks deliver the Lexa SCSS and do not duplicate the Boost Union SCSS.
     */
    public function test_scss_callbacks(): void {
        set_config('scsspre', '$lexa-test-pre: 1;', 'theme_boost_union');
        set_config('scss', '.lexa-test-post { color: red; }', 'theme_boost_union');
        $theme = \core\output\theme_config::load('lexa');

        $pre = $theme->get_pre_scss_code();
        $this->assertStringContainsString('// Lexa pre.', $pre);
        $this->assertStringContainsString('$lexa-test-pre: 1;', $pre);

        $main = theme_lexa_get_main_scss_content($theme);
        $this->assertStringContainsString('#block-region-landing', $main);

        $extra = $theme->get_extra_scss_code();
        $this->assertStringContainsString('.lexa-test-post', $extra);
        $this->assertDebuggingNotCalled();
    }

    /**
     * Test the user menu for not logged in users contains the custom menu items but no profile links.
     */
    public function test_user_menu_not_logged_in(): void {
        global $CFG, $PAGE;

        $CFG->customusermenuitems = "Lexa test link|/course/index.php\nprofile,moodle|/user/profile.php";
        $PAGE->set_url('/');
        $this->setUser(null);

        $primary = new \theme_lexa\output\navigation\primary($PAGE);
        $usermenu = $primary->get_user_menu($PAGE->get_renderer('core'));

        $this->assertArrayHasKey('unauthenticateduser', $usermenu);
        $titles = array_map(fn($item) => $item->title ?? null, $usermenu['items']);
        $this->assertContains('Lexa test link', $titles);
        $this->assertNotContains(get_string('profile'), $titles);
        $this->assertDebuggingNotCalled();
    }

    /**
     * Test the user menu for logged in users is delegated to the parent.
     */
    public function test_user_menu_logged_in(): void {
        global $PAGE;

        $this->setAdminUser();
        $PAGE->set_url('/');

        $primary = new \theme_lexa\output\navigation\primary($PAGE);
        $usermenu = $primary->get_user_menu($PAGE->get_renderer('core'));

        $this->assertArrayNotHasKey('unauthenticateduser', $usermenu);
        $this->assertNotEmpty($usermenu['items']);
        $this->assertDebuggingNotCalled();
    }
}
