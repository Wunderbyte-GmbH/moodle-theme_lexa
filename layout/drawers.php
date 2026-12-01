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
 * Lexa theme - Drawers page layout.
 *
 * This layout file is a copy of theme/boost_union/layout/drawers.php (Boost Union MOODLE_503_STABLE, v5.3-r4).
 * The untouched upstream copy is kept in drawers.php.upstream next to this file. When upgrading Boost Union,
 * diff the new upstream file against drawers.php.upstream and carry the changes over to this file.
 *
 * Lexa modifications compared to the Boost Union layout file are marked with 'LEXA:' comments:
 * * Use the Lexa primary navigation (custom user menu items for guests / not logged in users).
 * * Add the 'landing' block region.
 * * Add the 'notloggedin' body class.
 * * Render theme_lexa/drawers instead of theme_boost/drawers.
 *
 * Boost Union modifications compared to theme/boost/layout/drawers.php:
 *
 * Modifications compared to this layout file:
 * * Include activity navigation
 * * Include course related hints
 * * Include back to top button
 * * Include scroll spy
 * * Include footnote
 * * Include static pages
 * * Include accessibility pages
 * * Include Jvascript disabled hint
 * * Include advertisement tiles
 * * Include slider
 * * Include info banners
 * * Include additional block regions
 * * Handle admin setting for right-hand block drawer of site home
 * * Include smart menus
 * * Include course index modification
 *
 * @package   theme_lexa
 * @copyright 2022 Luca Bösch, BFH Bern University of Applied Sciences luca.boesch@bfh.ch
 * @copyright based on code from theme_boost by Bas Brands
 * @copyright 2024 G J Barnard.
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

// Require Boost Union's locallib.php.
require_once($CFG->dirroot . '/theme/boost_union/locallib.php');

// Add block button in editing mode.
$addblockbutton = $OUTPUT->addblockbutton();

if (isloggedin()) {
    $courseindexopen = (get_user_preferences('drawer-open-index', true) == true);

    if (isguestuser()) {
        $sitehomerighthandblockdrawerserverconfig = get_config('theme_boost_union', 'showsitehomerighthandblockdraweronguestlogin');
    } else {
        $sitehomerighthandblockdrawerserverconfig = get_config('theme_boost_union', 'showsitehomerighthandblockdraweronfirstlogin');
    }

    $isadminsettingyes = ($sitehomerighthandblockdrawerserverconfig == THEME_BOOST_UNION_SETTING_SELECT_YES);
    $blockdraweropen = (get_user_preferences('drawer-open-block', $isadminsettingyes)) == true;
} else {
    $courseindexopen = false;
    $blockdraweropen = false;

    if (get_config('theme_boost_union', 'showsitehomerighthandblockdraweronvisit') == THEME_BOOST_UNION_SETTING_SELECT_YES) {
        $blockdraweropen = true;
    }
}

if (defined('BEHAT_SITE_RUNNING') && get_user_preferences('behat_keep_drawer_closed') != 1) {
    try {
        if (
            get_config('theme_boost_union', 'showsitehomerighthandblockdraweronvisit') === false &&
            get_config('theme_boost_union', 'showsitehomerighthandblockdraweronguestlogin') === false &&
            get_config('theme_boost_union', 'showsitehomerighthandblockdraweronfirstlogin') === false
        ) {
            $blockdraweropen = true;
        }
    } catch (Exception $e) {
        echo $e->getMessage();

        $blockdraweropen = true;
    }
}

$extraclasses = ['uses-drawers'];
if ($courseindexopen) {
    $extraclasses[] = 'drawer-open-index';
}

$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
if (!$hasblocks) {
    $blockdraweropen = false;
}
$courseindex = core_course_drawer();
if (!$courseindex) {
    $courseindexopen = false;
}

// LEXA: Landing block region (only present on layouts which declare it in config.php).
$haslandingregion = in_array('landing', $PAGE->blocks->get_regions());
$landingblockshtml = $haslandingregion ? $OUTPUT->blocks('landing') : '';
$haslandingblocks = $haslandingregion &&
        (strpos($landingblockshtml, 'data-block=') !== false || !empty($addblockbutton));
// LEXA: End.

$forceblockdraweropen = $OUTPUT->firstview_fakeblocks();

$secondarynavigation = false;
$overflow = '';
if ($PAGE->has_secondary_navigation()) {
    $tablistnav = $PAGE->has_tablist_secondary_navigation();
    $moremenu = new \core\navigation\output\more_menu($PAGE->secondarynav, 'nav-tabs', true, $tablistnav);
    $secondarynavigation = $moremenu->export_for_template($OUTPUT);
    $overflowdata = $PAGE->secondarynav->get_overflow_menu_data();
    if (!is_null($overflowdata)) {
        $selectmenu = new \core\output\select_menu(
            'tertiarynavigation',
            $overflowdata->urls,
            $overflowdata->selected,
        );
        $selectmenu->set_label($overflowdata->label, $overflowdata->labelattributes);
        $overflow = $selectmenu->export_for_template($OUTPUT);
    }
}

// Load the navigation from boost_union primary navigation, the extended version of core primary navigation.
// It includes the smart menus and menu items, for multiple locations.
// LEXA: Use the Lexa subclass of the Boost Union primary navigation.
$primary = new \theme_lexa\output\navigation\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$primarymenu = $primary->export_for_template($renderer);

// Add special class selectors to improve the Smart menus SCSS selectors.
if (isset($primarymenu['includesmartmenu']) && $primarymenu['includesmartmenu'] == true) {
    $extraclasses[] = 'theme-boost-union-smartmenu';
}


// Include the extra classes for the course index modification.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/courseindex.php');

// Include the extra classes for the section appearance modification.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/sectionappearance.php');

$buildregionmainsettings = !$PAGE->include_region_main_settings_in_header_actions() && !$PAGE->has_secondary_navigation();
// If the settings menu will be included in the header then don't add it here.
$regionmainsettingsmenu = $buildregionmainsettings ? $OUTPUT->region_main_settings_menu() : false;

// LEXA: Add a body class for guests and not logged in users.
if (!isloggedin() || isguestuser()) {
    $extraclasses[] = 'notloggedin';
}

$bodyattributes = $OUTPUT->body_attributes($extraclasses); // In the original layout file, this line is place more above,
                                                           // but we amended $extraclasses and had to move it.

$header = $PAGE->activityheader;
$headercontent = $header->export_for_template($renderer);

$coursefullname = $PAGE->course?->fullname ? format_string(
    $PAGE->course->fullname,
    true,
    ['context' => context_course::instance($PAGE->course->id), 'escape' => false],
) : '';
$courseurl = $PAGE->course ? new \core\url('/course/view.php', ['id' => $PAGE->course->id]) : null;

$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), "escape" => false]),
    'coursefullname' => $coursefullname,
    'courseurl' => $courseurl ? $courseurl->out(false) : null,
    'output' => $OUTPUT,
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'landingblocks' => $landingblockshtml, // LEXA.
    'haslandingblocks' => $haslandingblocks, // LEXA.
    'bodyattributes' => $bodyattributes,
    'courseindexopen' => $courseindexopen,
    'blockdraweropen' => $blockdraweropen,
    'courseindex' => $courseindex,
    'primarymoremenu' => $primarymenu['moremenu'],
    'includesmartmenu' => !empty($primarymenu['includesmartmenu']),
    'secondarymoremenu' => $secondarynavigation ?: false,
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'forceblockdraweropen' => $forceblockdraweropen,
    'regionmainsettingsmenu' => $regionmainsettingsmenu,
    'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
    'overflow' => $overflow,
    'headercontent' => $headercontent,
    'addblockbutton' => $addblockbutton,
];

// Include the template content for the course related hints.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/courserelatedhints.php');

// Include the template content for the block regions.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/blockregions.php');

// Include the content for the back to top button.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/backtotopbutton.php');

// Include the content for the Boost Union footer buttons.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/footerbuttons.php');

// Include the content for the scrollspy.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/scrollspy.php');

// Include the template content for the footnote.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/footnote.php');

// Include the template content for the static pages.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/staticpages.php');

// Include the template content for the accessibility pages.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/accessibilitypages.php');

// Include the template content for the footer button.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/footer.php');

// Include the template content for the JavaScript disabled hint.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/javascriptdisabledhint.php');

// Include the template content for the info banners.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/infobanners.php');

// Include the template content for the navbar.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/navbar.php');

// Include the template content for the advertisement tiles, but only if we are on the frontpage.
if ($PAGE->pagelayout == 'frontpage') {
    require_once($CFG->dirroot . '/theme/boost_union/layout/includes/advertisementtiles.php');
}

// Include the template content for the slider, but only if we are on the frontpage.
if ($PAGE->pagelayout == 'frontpage') {
    require_once($CFG->dirroot . '/theme/boost_union/layout/includes/slider.php');
}

// Include the template content for the smart menus.
require_once($CFG->dirroot . '/theme/boost_union/layout/includes/smartmenus.php');

// LEXA: Let BU MWP post-process the template context if present, but always render the Lexa drawers template
// as the landing region only exists there.
if (
    \theme_boost_union\local\mwp::extension_present() == true &&
        class_exists('\\local_boost_union_mwp\\local\\layouts') &&
        method_exists('\\local_boost_union_mwp\\local\\layouts', 'postprocess_drawers_templatecontext')
) {
    $templatecontext = \local_boost_union_mwp\local\layouts::postprocess_drawers_templatecontext($templatecontext);
}

// LEXA: Render drawers.mustache from theme_lexa (based on theme_boost/drawers as overridden in theme_boost_union).
echo $OUTPUT->render_from_template('theme_lexa/drawers', $templatecontext);
