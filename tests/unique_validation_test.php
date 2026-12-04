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
 * Regression tests for unique multiselect values.
 *
 * @package customfield_multiselect
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \customfield_multiselect\data_controller
 */
#[\PHPUnit\Framework\Attributes\CoversClass(data_controller::class)]
final class unique_validation_test extends \advanced_testcase {
    /**
     * Array submissions use the same CSV representation as saved values.
     */
    public function test_unique_array_validation(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category();
        $field = $generator->create_field([
            'categoryid' => $category->get('id'),
            'shortname' => 'choices',
            'type' => 'multiselect',
            'configdata' => ['options' => "a\nb\nc", 'uniquevalues' => 1],
        ]);
        $course = $this->getDataGenerator()->create_course();
        $saved = $generator->add_instance_data($field, $course->id, [0, 1]);
        $new = \core_customfield\data_controller::create(0, null, $field);
        $elementname = $new->get_form_element_name();

        $this->assertSame(
            [$elementname => get_string('erroruniquevalues', 'core_customfield')],
            $new->instance_form_validation([$elementname => [0, 1]], [])
        );
        $this->assertSame([], $new->instance_form_validation([$elementname => [1, 2]], []));
        $this->assertSame([], $new->instance_form_validation([$elementname => []], []));
        $this->assertSame([], $saved->instance_form_validation([$elementname => [0, 1]], []));
        $this->assertSame('0,1', $saved->get_value());

        // Index zero is a selection, not an empty value.
        $saved->set_value([0]);
        $saved->save();
        $this->assertArrayHasKey($elementname, $new->instance_form_validation([$elementname => [0]], []));
        $this->assertSame([], $saved->instance_form_validation([$elementname => [0]], []));
    }
}
