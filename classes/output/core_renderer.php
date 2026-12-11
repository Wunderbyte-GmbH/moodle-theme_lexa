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

namespace theme_lexa\output;

use core\exception\coding_exception;
use core\output\html_writer;
use core_block\output\block_contents;
use core_block\output\block_move_target;
use stdClass;

/**
 * Core renderer.
 *
 * Only the 'landing' block region is rendered differently from Boost Union / Moodle core.
 * Everything else is delegated to the parent implementation so that upstream fixes are picked up automatically.
 */
class core_renderer extends \theme_boost_union\output\core_renderer {
    /** @var string The name of the Lexa landing block region. */
    const LANDING_REGION = 'landing';

    /**
     * Returns the CSS classes to apply to the body tag.
     *
     * Modifications compared to the parent function:
     * * Remove the 'limitedwidth' class on the frontpage.
     *
     * @param array $additionalclasses Any additional classes to apply.
     * @return string
     */
    public function body_css_classes(array $additionalclasses = []) {
        $classes = parent::body_css_classes($additionalclasses);
        if ($this->page->pagelayout == 'frontpage') {
            $classes = implode(' ', array_filter(
                explode(' ', $classes),
                fn($class) => $class !== '' && $class !== 'limitedwidth'
            ));
        }
        return $classes;
    }

    /**
     * Returns standard main content placeholder.
     * Designed to be called in theme layout.php files.
     *
     * @return string HTML fragment.
     */
    public function main_content() {
        // This is here because it is the only place we can inject the "main" role over the entire main content area
        // without requiring all theme's to manually do it, and without creating yet another thing people need to
        // remember in the theme.  But in 'Lexa' this is needed to be overridden because of the landing block region
        // being complimentary, therefore the 'main' role is specified in the the drawers.mustache file.
        // This is an unfortunate hack. DO NO EVER add anything more here.
        // DO NOT add classes.
        // DO NOT add an id.
        return '<div>' . $this->unique_main_content_token . '</div>';
    }

    /**
     * Get the HTML for blocks in the given region.
     *
     * Modifications compared to the parent function:
     * * In editing mode, add the region name as title above the region (as there are many regions in Boost Union).
     *
     * @param string $region The region to get HTML for.
     * @param array $classes Wrapping tag classes.
     * @param string $tag Wrapping tag.
     * @param boolean $fakeblocksonly Include fake blocks only.
     * @return string HTML.
     */
    public function blocks($region, $classes = [], $tag = 'aside', $fakeblocksonly = false) {
        $html = parent::blocks($region, $classes, $tag, $fakeblocksonly);

        if ($this->page->user_is_editing()) {
            // Inject the title directly after the opening tag of the region.
            $displayregion = $this->page->apply_theme_region_manipulations($region);
            $title = $this->block_region_title($displayregion);
            $pos = strpos($html, '>');
            if ($title !== '' && $pos !== false) {
                $html = substr($html, 0, $pos + 1) . $title . substr($html, $pos + 1);
            }
        }

        return $html;
    }

    /**
     * Get the HTML for block title in the given region.
     *
     * @param string $region The region to get HTML for.
     * @return string HTML.
     */
    protected function block_region_title($region) {
        $stringmanager = get_string_manager();
        if ($stringmanager->string_exists('region-' . $region, 'theme_lexa')) {
            $title = get_string('region-' . $region, 'theme_lexa');
        } else if ($stringmanager->string_exists('region-' . $region, 'theme_boost_union')) {
            $title = get_string('region-' . $region, 'theme_boost_union');
        } else {
            return '';
        }

        return html_writer::tag(
            'p',
            $title,
            ['class' => 'block-region-title col-12 text-center fst-italic fw-bold']
        );
    }

    /**
     * Output all the blocks in a particular region.
     *
     * Modifications compared to the parent function:
     * * Blocks in the landing region are rendered without title and chrome when not editing.
     *
     * @param string $region the name of a region on this page.
     * @param boolean $fakeblocksonly Output fake block only.
     * @return string the HTML to be output.
     */
    public function blocks_for_region($region, $fakeblocksonly = false) {
        if ($region !== self::LANDING_REGION || $this->page->user_is_editing()) {
            return parent::blocks_for_region($region, $fakeblocksonly);
        }

        $blockcontents = $this->page->blocks->get_content_for_region($region, $this);
        $output = '';
        foreach ($blockcontents as $bc) {
            if ($bc instanceof block_contents) {
                if ($fakeblocksonly && !$bc->is_fake()) {
                    // Skip rendering real blocks if we only want to show fake blocks.
                    continue;
                }
                $output .= html_writer::div($this->landing_block($bc), 'landingblock');
            } else if ($bc instanceof block_move_target) {
                // Block move targets are only used in editing mode, which is handled by the parent.
                continue;
            } else {
                throw new coding_exception('Unexpected type of thing (' . get_class($bc) . ') found in list of block contents.');
            }
        }
        return $output;
    }

    /**
     * Render a block of the landing region.
     *
     * A block title of the form 'Some title [cssclass1 cssclass2]' adds the classes in the brackets to the block.
     *
     * @param block_contents $bc The block contents.
     * @return string the HTML to be output.
     */
    protected function landing_block(block_contents $bc): string {
        $bc = clone($bc); // Avoid messing up the object passed in.

        $class = $bc->attributes['class'] ?? '';
        if (preg_match('/\[(.*?)\]/', (string) $bc->title, $matches)) {
            $class .= ' ' . s(trim($matches[1]));
        }

        $id = !empty($bc->attributes['id']) ? $bc->attributes['id'] : uniqid('block-');
        $context = new stdClass();
        $context->skipid = $bc->skipid;
        $context->blockinstanceid = $bc->blockinstanceid ?: uniqid('fakeid-');
        $context->id = $id;
        $context->hidden = $bc->collapsible == block_contents::HIDDEN;
        // The title itself is not displayed, but used for the skip link and the aria label (without the class brackets).
        $context->skiptitle = trim(preg_replace('/\[.*?\]/', '', strip_tags((string) $bc->title)));
        $context->showskiplink = !empty($context->skiptitle);
        $context->arialabel = $bc->arialabel ?: $context->skiptitle;
        $context->ariarole = !empty($bc->attributes['role']) ? $bc->attributes['role'] : '';
        $context->class = $class;
        $context->type = $bc->attributes['data-block'] ?? '';
        $context->content = $bc->content;
        $context->annotation = $bc->annotation;
        $context->footer = $bc->footer;

        return $this->render_from_template('theme_lexa/landing_block', $context);
    }
}
