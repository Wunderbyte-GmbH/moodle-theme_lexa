Introduction
============
Lexa theme.

About
=====
Copyright  2024 G J Barnard
           - https://gjbarnard.co.uk and http://moodle.org/user/profile.php?id=442195.
License    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.

Free Software
=============
The Lexa theme is 'free' software under the terms of the GNU GPLv3 License, please see 'COPYING.txt'.

You have all the rights granted to you by the GPLv3 license.  If you are unsure about anything, then the
FAQ - www.gnu.org/licenses/gpl-faq.html - is a good place to look.

Required version of Moodle
==========================
This version works with Moodle 5.3 version 2026100500.00 (Build: 20261005) and above within the MOODLE_503_STABLE branch until the
next release.

It requires Boost Union v5.3-r4 (2026100505) or later from the MOODLE_503_STABLE branch.

Please ensure that your hardware and software complies with 'Requirements' in '[Installing Moodle](https://docs.moodle.org/503/en/Installing_Moodle)'.

Since Moodle 5.1 the Moodle code lives in a 'public' sub folder, so the theme goes into '/public/theme/lexa/'.

Upgrading Boost Union / Moodle
==============================
Lexa follows the approach of the official Boost Union Child boilerplate: 'config.php' inherits the whole Boost Union
config and Lexa only overrides what differs. Renderers and the primary navigation delegate to their parents.

Only these files are copies of Boost Union files and need to be synced when Boost Union is upgraded:

 * layout/drawers.php (upstream copy: layout/drawers.php.upstream)
 * templates/drawers.mustache (upstream copy: templates/drawers.mustache.upstream)
 * templates/core/user_menu.mustache (upstream copy: templates/core/user_menu.mustache.upstream)

For each, diff the new Boost Union file against the '.upstream' file, apply the changes to the Lexa file
(Lexa changes are marked with 'LEXA'), then replace the '.upstream' file with the new Boost Union file.

The templates in 'templates/local_wb_news' and 'templates/mod_booking' override templates of those plugins and
need to be checked whenever those plugins are upgraded.

Run the PHPUnit and Behat tests (see '.github/workflows/ci.yml') after every upgrade - they fail on any
debugging / deprecation message.

Installation
============
 1. Ensure you have the version of Moodle as stated above in 'Required version of Moodle'.  This is essential as the
    theme relies on underlying core code that is out of my control.
 2. Login as an administrator and put Moodle in 'Maintenance Mode' so that there are no users using it bar you as the administrator.
 3. Copy the extracted 'lexa' folder to the '/public/theme/' folder.
 4. Go to 'Site administration' -> 'Notifications' and follow standard the 'plugin' update notification.
 5. Select as the theme for the site.
 6. Put Moodle out of Maintenance Mode.

Upgrading
=========
 1. Ensure you have the version of Moodle as stated above in 'Required version of Moodle'.  This is essential as the
    theme relies on underlying core code that is out of my control.
 2. Login as an administrator and put Moodle in 'Maintenance Mode' so that there are no users using it bar you as the administrator.
 3. Make a backup of your old 'lexa' folder in '/theme/' and then delete the folder.
 4. Copy the replacement extracted 'lexa' folder to the '/theme/' folder.
 5. Go to 'Site administration' -> 'Notifications' and follow standard the 'plugin' update notification.
 6. If automatic 'Purge all caches' appears not to work by lack of display etc. then perform a manual 'Purge all caches'
    under 'Home -> Site administration -> Development -> Purge all caches'.
 7. Put Moodle out of Maintenance Mode.

Uninstallation
==============
 1. Put Moodle in 'Maintenance Mode' so that there are no users using it bar you as the administrator.
 2. Change the theme to another theme of your choice.
 3. In '/theme/' remove the folder 'lexa'.
 4. Put Moodle out of Maintenance Mode.

Privacy
=======
The Lexa theme inherits settings and user preferences from the parent Boost Union and Boost themes, please examine the 'Plugin privacy compliance registry' for 'Boost Union' and 'Boost' for details.  For the settings, it is your responsibility to ensure that no user data is entered in any of the free text fields.  Setting a setting will result in that action being logged within the core Moodle logging system against the user whom changed it, this is outside of the themes control, please see the core logging system for privacy compliance for this.  When uploading images, you should avoid uploading images with embedded location data (EXIF GPS) included or other such personal data.  It would be possible to extract any location / personal data from the images.  Please examine the code carefully to be sure that it complies with your interpretation of your privacy laws.  I am not a lawyer and my analysis is based on my interpretation.

Version Information
===================
See Changes.md

Me
==
G J Barnard MSc. BSc(Hons)(Sndw). MBCS. CEng. CITP. PGCE.
Moodle profile: https://moodle.org/user/profile.php?id=442195
Web profile   : https://gjbarnard.co.uk
