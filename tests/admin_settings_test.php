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

namespace report_customsql;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->libdir . '/upgradelib.php');
require_once($CFG->dirroot . '/report/customsql/db/upgrade.php');
require_once($CFG->dirroot . '/report/customsql/db/install.php');

/**
 * Tests for report_customsql admin settings.
 *
 * @package report_customsql
 * @copyright 2026 ISB Bayern
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class admin_settings_test extends \advanced_testcase {
    /**
     * The category setting is omitted until there are categories to select.
     *
     * @coversNothing
     */
    public function test_category_setting_not_registered_without_categories(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $DB->delete_records('report_customsql_categories');
        set_config('version', 1, 'report_customsql');

        $adminroot = admin_get_root(true, true);
        $settings = admin_find_write_settings($adminroot, ['s_report_customsql_customsqlcategories' => []]);
        $this->assertArrayNotHasKey('s_report_customsql_customsqlcategories', $settings);
    }

    /**
     * The category setting is initialized to an empty selection when upgrading.
     *
     * @covers ::xmldb_report_customsql_upgrade
     */
    public function test_upgrade_initializes_empty_category_setting(): void {
        $this->resetAfterTest();
        set_config('version', 2025102103, 'report_customsql');
        unset_config('customsqlcategories', 'report_customsql');

        xmldb_report_customsql_upgrade(2025102103);

        $this->assertSame('', get_config('report_customsql', 'customsqlcategories'));
    }

    /**
     * The category setting is initialized during installation.
     *
     * @covers ::xmldb_report_customsql_install
     */
    public function test_install_initializes_empty_category_setting(): void {
        $this->resetAfterTest();
        unset_config('customsqlcategories', 'report_customsql');

        xmldb_report_customsql_install();

        $this->assertSame('', get_config('report_customsql', 'customsqlcategories'));
    }

    /**
     * The category setting is registered when categories are available.
     *
     * @coversNothing
     */
    public function test_category_setting_registered_with_categories(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $DB->insert_record('report_customsql_categories', (object) ['name' => 'Test category']);
        set_config('version', 1, 'report_customsql');

        $adminroot = admin_get_root(true, true);
        $settings = admin_find_write_settings($adminroot, ['s_report_customsql_customsqlcategories' => []]);
        $this->assertArrayHasKey('s_report_customsql_customsqlcategories', $settings);
    }
}
