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
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/*
 * How the SCSS of Lexa is composed:
 *
 * Moodle core calls the pre / extra SCSS callbacks of all parent themes (Boost, Boost Union) on its own,
 * passing the Lexa theme config. The Boost Union settings 'scss' and 'scsspre' are replicated into the
 * Lexa theme config in config.php, so Boost core picks them up. Thus, the Lexa callbacks below must only
 * add Lexa's own SCSS. Adding the Boost Union pre / extra SCSS here again would add it twice.
 */

/**
 * Get SCSS to prepend.
 *
 * @param \core\output\theme_config $theme The theme config object.
 * @return string SCSS.
 */
function theme_lexa_get_pre_scss($theme) {
    // Load first to override defaults in Bootstrap etc.
    return theme_lexa_get_scss_file('lexapre.scss');
}

/**
 * Returns the main SCSS content.
 *
 * @param \core\output\theme_config $theme The theme config object.
 * @return string SCSS.
 */
function theme_lexa_get_main_scss_content($theme) {
    global $CFG;

    require_once($CFG->dirroot . '/theme/boost_union/lib.php');

    // As a start, get the main SCSS from Boost Union (which includes Boost core's preset).
    // It needs to be the Boost Union theme config so that its settings are used.
    $scss = theme_boost_union_get_main_scss_content(\core\output\theme_config::load('boost_union'));

    // Then add Lexa's main SCSS.
    $scss .= "\n" . theme_lexa_get_scss_file('lexa.scss');

    return $scss;
}

/**
 * Inject additional SCSS.
 *
 * @param \core\output\theme_config $theme The theme config object.
 * @return string SCSS.
 */
function theme_lexa_get_extra_scss($theme) {
    // Nothing to add here (yet). See the note at the top of this file.
    return '';
}

/**
 * Read a SCSS file of this theme.
 *
 * Uses the theme directory as found by core_component, so this works with $CFG->themedir
 * and with the 'public' directory layout of Moodle 5.1+.
 *
 * @param string $filename The file name within the scss directory of this theme.
 * @return string SCSS.
 */
function theme_lexa_get_scss_file(string $filename): string {
    $themedir = \core\component::get_plugin_directory('theme', 'lexa');
    $path = $themedir . '/scss/' . $filename;
    if (!is_readable($path)) {
        return '';
    }
    return (string) file_get_contents($path);
}

/**
 * Callback function which allows themes to alter the CSS URLs.
 * Delegates to Boost Union so that Boost Union flavours work with Lexa as well.
 *
 * @param mixed $urls The CSS URLs (passed as reference).
 */
function theme_lexa_alter_css_urls(&$urls) {
    global $CFG;

    require_once($CFG->dirroot . '/theme/boost_union/lib.php');

    if (function_exists('theme_boost_union_alter_css_urls')) {
        theme_boost_union_alter_css_urls($urls);
    }
}
