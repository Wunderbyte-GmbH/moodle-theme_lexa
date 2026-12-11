Version Information
===================

Version 503.0.1
---------------
1. Moodle 5.3 and Boost Union v5.3-r4 (MOODLE_503_STABLE) support.
2. config.php inherits the Boost Union config (Boost Union Child approach) instead of duplicating it.
3. Fixed theme_lexa_get_pre_scss() discarding the Boost Union Pre SCSS setting and the Boost Union SCSS being added twice.
4. Boost Union flavours now work with Lexa (alter_css_urls callback).
5. Renderer delegates to Boost Union for all regions but 'landing' (keeps region edit capability checks and core a11y).
6. Layout and drawers templates re-synced with Boost Union 503, upstream copies kept as '.upstream'.
7. Bootstrap 5 and Font Awesome 6 classes / data attributes in all templates, including the mod_booking overrides (Bootstrap 4 compatibility ends in Moodle 6.0).
8. Fixed myprofile renderer losing the data-profile-block attribute and a missing space when a category has classes.
9. CI for Moodle 5.3 with PHPUnit and Behat smoke tests.

Version 405.0.1
---------------
1. Minimal theme with the parent of Boost Union.
2. Move 'main' role from the 'main_content' method because of the landing block region being
   complimentary, therefore the it is specified in the the drawers.mustache file instead.

Version 404.0.1
---------------
1. Minimal theme with the parent of Boost Union.

Version 403.0.8
---------------
1. Tidied navbar and added SCSS variables in lexapre.scss to aid changes / customisation.

Version 403.0.7
---------------
1. Tidied selection of theme settings in 'Appearance'.
2. Add 'hideuseruserrole' general setting to show / not show the user's role in the navbar.

Version 403.0.6
---------------
1. Added primary menu adjustment when page is scrolled JS.
2. Show only a footer list if it has content.
3. Use theme lang string for 'Social' in the footer.

Version 403.0.5
---------------
1. Remove search and tidy navbar.

Version 403.0.4
---------------
1. Add 'Landing' region on front page and dashboard pages.

Version 403.0.3
---------------
1. Adjust scrolled navbar grid.
2. Fix navbar dropdown going underneath the drawers.
3. Add 'navbarscrolledlayout' setting to facilitate adjustment of the layout of the scrolled navbar.

Version 403.0.2
---------------
1. Depends on Boost Union v4.3-r11.

Version 403.0.1
---------------
1. First version for Moodle 4.3.
