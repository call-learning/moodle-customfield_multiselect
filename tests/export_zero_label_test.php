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
 * Regression tests for option labels containing zero.
 *
 * @package customfield_multiselect
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \customfield_multiselect\data_controller::export_value
 */
#[\PHPUnit\Framework\Attributes\CoversClass(data_controller::class)]
final class export_zero_label_test extends \advanced_testcase {
    /**
     * Zero remains visible both alone and among other selected labels.
     */
    public function test_export_preserves_zero_label(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category();
        $field = $generator->create_field([
            'categoryid' => $category->get('id'),
            'shortname' => 'choices',
            'type' => 'multiselect',
            'configdata' => ['options' => "0\none\ntwo"],
        ]);
        $course = $this->getDataGenerator()->create_course();
        $data = $generator->add_instance_data($field, $course->id, [0]);
        $this->assertSame('0', $data->export_value());

        $data->set_value([0, 1]);
        $this->assertSame('0, one', $data->export_value());
        $data->set_value([1, 0, 2]);
        $this->assertSame('one, 0, two', $data->export_value());
        $data->set_value([2, 0]);
        $this->assertSame('two, 0', $data->export_value());
        $data->set_value([99, 0]);
        $this->assertSame('0', $data->export_value());
        $data->set_value([]);
        $this->assertNull($data->export_value());
    }
}
