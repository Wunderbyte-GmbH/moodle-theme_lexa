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
 * @package    theme_lexa
 * @copyright  2024 G J Barnard.
 *               {@link https://gjbarnard.co.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.
 */

defined('MOODLE_INTERNAL') || die;

// Let codechecker ignore some sniffs for this file as we do not need a login check here.
// phpcs:disable moodle.Files.RequireLogin.Missing

// As a start, inherit the whole theme config from Boost Union (this is the approach of the official
// Boost Union Child boilerplate). This way, new or changed Boost Union settings (layouts, callbacks, fallback CSS
// handling, removed primary navigation items, MWP support ...) are picked up automatically after an upgrade.
// This statement uses require (and not require_once) by purpose to make sure that all Boost Union settings are added
// to the $THEME object even if the Boost Union config was already included in some other place.
require($CFG->dirroot . '/theme/boost_union/config.php');

// Then, overwrite only the settings which differ between Boost Union and Lexa.
$THEME->name = 'lexa';
$THEME->parents = ['boost_union', 'boost'];
$THEME->scss = function ($theme) {
    return theme_lexa_get_main_scss_content($theme);
};
$THEME->prescsscallback = 'theme_lexa_get_pre_scss';
$THEME->extrascsscallback = 'theme_lexa_get_extra_scss';

// We need to duplicate the rendererfactory even if it is set to the same value as in Boost Union.
// The theme_config::get_renderer() method needs it to be directly in the theme_config object.
$THEME->rendererfactory = 'theme_overridden_renderer_factory';

// Add the Lexa 'landing' block region to the front page, the course category and the dashboard layouts.
foreach (['frontpage', 'coursecategory', 'mydashboard'] as $lexalayout) {
    if (isset($THEME->layouts[$lexalayout]) && !in_array('landing', $THEME->layouts[$lexalayout]['regions'])) {
        $THEME->layouts[$lexalayout]['regions'][] = 'landing';
    }
}
unset($lexalayout);

// Lastly, replicate some settings from Boost Union at runtime into Lexa's settings.
// This is necessary if Moodle core code accesses a theme setting at $this->page->theme->settings->*.
// In this case, the setting must exist in the currently active theme, otherwise it won't be found.
// During the initial installation, the config table can't be accessed yet.
if (!during_initial_install()) {
    // Unaddableblocks - called from blocklib.php.
    // SCSS - called in theme_boost_get_extra_scss().
    // SCSSpre - called in theme_boost_get_pre_scss().
    foreach (['unaddableblocks', 'scss', 'scsspre'] as $lexasetting) {
        $lexavalue = get_config('theme_boost_union', $lexasetting);
        if (!empty($lexavalue)) {
            if (!isset($THEME->settings) || !is_object($THEME->settings)) {
                $THEME->settings = new stdClass();
            }
            $THEME->settings->$lexasetting = $lexavalue;
        }
    }
    unset($lexasetting, $lexavalue);
}
