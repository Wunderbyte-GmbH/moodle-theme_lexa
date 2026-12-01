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

namespace theme_lexa\output\navigation;

use core\output\renderer_base;
use stdClass;

/**
 * Lexa theme.
 * Primary navigation renderable.
 *
 * Instead of copying the user menu code from Moodle core / Boost Union (which breaks with every major release),
 * this class only post-processes the output of the parent implementation.
 *
 * @package    theme_lexa
 * @copyright  2021 onwards Peter Dias
 * @copyright  2023 bdecent GmbH <https://bdecent.de>
 * @copyright  2024 G J Barnard.  Based upon work done by Peter Dias and bdecent GmbH.
 *               {@link https://moodle.org/user/profile.php?id=442195}
 *               {@link https://gjbarnard.co.uk}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.
 */
class primary extends \theme_boost_union\output\navigation\primary {
    /**
     * Get/Generate the user menu.
     *
     * Modifications compared to the parent function:
     * * For guests and not logged in users, add the custom user menu items ($CFG->customusermenuitems),
     *   except for links to the profile page, so that they are shown in the Lexa user menu panel.
     *
     * @param renderer_base $output
     * @return array
     */
    public function get_user_menu(renderer_base $output): array {
        $usermenu = parent::get_user_menu($output);

        if (array_key_exists('unauthenticateduser', $usermenu)) {
            $items = self::get_unauthenticated_user_menu_items();
            if (!empty($items)) {
                $usermenu['items'] = $items;
            }
        }

        return $usermenu;
    }

    /**
     * Get the custom user menu items for guests and not logged in users.
     *
     * @return array Menu items as expected by core/user_action_menu_items or an empty array.
     */
    protected static function get_unauthenticated_user_menu_items(): array {
        global $CFG;

        if (empty($CFG->customusermenuitems)) {
            return [];
        }

        // Remove the lines which link to the profile page as those make no sense for not logged in users.
        $lines = [];
        foreach (explode("\n", $CFG->customusermenuitems) as $line) {
            $line = trim($line);
            if ($line !== '' && !str_contains($line, 'profile.php')) {
                $lines[] = $line;
            }
        }
        if (empty($lines)) {
            return [];
        }

        $navitems = self::convert_text_to_menu_items(implode("\n", $lines));

        $custommenucount = 0;
        foreach ($navitems as $item) {
            if ($item->itemtype !== 'divider' && $item->itemtype !== 'invalid') {
                $custommenucount++;
            }
        }
        if ($custommenucount === 0) {
            return [];
        }

        // Add a divider between the custom items and the guest hint / login link.
        $divider = new stdClass();
        $divider->itemtype = 'divider';
        $navitems[] = $divider;

        // Normalise the items for the template (in case the API does not set these flags itself).
        return array_map(function ($item) {
            $item->divider = $item->itemtype == 'divider';
            $item->link = $item->itemtype == 'link';
            if (!empty($item->pix)) {
                $item->pixicon = $item->pix;
                unset($item->pix);
            }
            return $item;
        }, $navitems);
    }

    /**
     * Convert the custom user menu text into menu items using the API of the running Moodle version.
     *
     * @param string $text The menu items definition.
     * @return array
     */
    protected static function convert_text_to_menu_items(string $text): array {
        global $CFG, $PAGE;

        // Moodle 5.3+ (MDL-82650).
        if (method_exists(\core\user::class, 'convert_text_to_menu_items')) {
            return \core\user::convert_text_to_menu_items($text);
        }

        // Older versions.
        require_once($CFG->dirroot . '/user/lib.php');
        return user_convert_text_to_menu_items($text, $PAGE);
    }
}
