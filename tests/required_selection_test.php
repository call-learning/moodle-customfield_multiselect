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
 * Regression tests for empty required multiselect submissions.
 *
 * @package customfield_multiselect
 * @copyright 2026 Andreas Giesen <andreas@108design.com>
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \customfield_multiselect\data_controller
 */
#[\PHPUnit\Framework\Attributes\CoversClass(data_controller::class)]
final class required_selection_test extends \advanced_testcase {
    /**
     * Required and optional selections submitted through the native form.
     *
     * @return array
     */
    public static function selection_provider(): array {
        return [
            'required hidden marker' => [true, '_qf__force_multiselect_submission', false],
            'required invalid option' => [true, [99], false],
            'required index zero' => [true, [0], true],
            'required absent field' => [true, null, false],
            'optional hidden marker' => [false, '_qf__force_multiselect_submission', true],
            'optional index zero' => [false, [0], true],
        ];
    }

    /**
     * The hidden multiselect submission marker does not satisfy a required field.
     *
     * @param bool $required whether a selection is required
     * @param mixed $selection submitted value, or null to omit the field
     * @param bool $expected whether the form should validate
     * @dataProvider selection_provider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('selection_provider')]
    public function test_required_selection(bool $required, $selection, bool $expected): void {
        global $CFG;
        require_once($CFG->dirroot . '/customfield/tests/fixtures/test_instance_form.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator()->get_plugin_generator('core_customfield');
        $category = $generator->create_category();
        $field = $generator->create_field([
            'categoryid' => $category->get('id'),
            'shortname' => 'choices',
            'type' => 'multiselect',
            'configdata' => ['options' => "a\nb", 'required' => (int) $required],
        ]);
        $course = $this->getDataGenerator()->create_course();
        $submitdata = (array) $course;
        if ($selection !== null) {
            $submitdata['customfield_choices'] = $selection;
        }
        \core_customfield_test_instance_form::mock_submit($submitdata, []);
        $form = new \core_customfield_test_instance_form('POST', [
            'handler' => $field->get_handler(), 'instance' => $course,
        ]);
        $this->assertSame($expected, $form->is_validated());
        if ($expected && $selection === [0]) {
            $this->assertEquals([0], $form->get_data()->customfield_choices);
        }
    }
}
