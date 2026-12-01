@theme @theme_lexa
Feature: Lexa theme smoke test
  In order to be sure that Lexa works with the installed Moodle and Boost Union versions
  As any user
  I need to be able to use the main pages without errors or debugging messages

  Background:
    Given the following config values are set as admin:
      | theme               | lexa                                           |
      | customusermenuitems | Lexa test link\|/course/index.php               |

  Scenario: Not logged in users see the Lexa user menu with custom items and the login link
    When I am on site homepage
    Then "#user-menu-toggle" "css_element" should exist
    And I click on "#user-menu-toggle" "css_element"
    And I should see "Lexa test link" in the "#user-action-menu" "css_element"
    And I should see "Log in" in the "#user-action-menu" "css_element"

  Scenario: Admins can use the main pages and see the landing region while editing
    Given I log in as "admin"
    When I am on site homepage
    And I turn editing mode on
    Then I should see "Landing" in the "#block-region-landing" "css_element"
    And I follow "Dashboard"
    And "#block-region-landing" "css_element" should exist
    And I follow "Profile" in the user menu
    And "section[data-profile-block='contact']" "css_element" should exist
