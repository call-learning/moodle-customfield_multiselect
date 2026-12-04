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

namespace customfield_multiselect;

/**
 * Regression tests for whitespace in configured default values.
 *
 * @package customfield_multiselect
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \customfield_multiselect\field_controller::config_form_validation
 * @covers \customfield_multiselect\data_controller::get_default_value
 */
#[\PHPUnit\Framework\Attributes\CoversClass(field_controller::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(data_controller::class)]
final class default_whitespace_test extends \advanced_testcase {
    /**
     * Configuration and stored defaults agree with the trimmed form defaults.
     */
    public function test_default_labels_allow_surrounding_whitespace(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category();
        $options = "a\nb\nc";
        $field = $generator->create_field([
            'categoryid' => $category->get('id'),
            'shortname' => 'choices',
            'type' => 'multiselect',
            'configdata' => ['options' => $options, 'defaultvalue' => ' b, c '],
        ]);

        $this->assertSame([], $field->config_form_validation([
            'configdata' => ['options' => $options, 'defaultvalue' => ' b, c '],
        ]));
        $data = \core_customfield\data_controller::create(0, null, $field);
        $this->assertSame('1,2', $data->get_default_value());
        $this->assertSame('b, c', $data->export_value());

        $errors = $field->config_form_validation([
            'configdata' => ['options' => $options, 'defaultvalue' => ' b, unknown '],
        ]);
        $this->assertSame(
            ['configdata[defaultvalue]' => get_string('errordefaultvaluenotinlist', 'customfield_multiselect', 'unknown')],
            $errors
        );
    }
}
