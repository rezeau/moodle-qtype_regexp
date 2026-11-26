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

namespace qtype_regexp\local;

/**
 * Unit tests for the regexp helper class.
 *
 * @package    qtype_regexp
 * @copyright  2026 Joseph Rézeau
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(helper::class)]
final class helper_test extends \basic_testcase {

    /**
     * Build a minimal question object for the helper.
     *
     * @param string[] $answers answer texts; the first one is the correct answer.
     * @return \stdClass
     */
    private function make_question(array $answers): \stdClass {
        $question = new \stdClass();
        $question->id = 0;
        $question->usecase = 0;
        $question->usehint = 0;
        $question->answers = [];
        foreach ($answers as $i => $text) {
            $answer = new \stdClass();
            $answer->answer = $text;
            $answer->fraction = 1;
            $question->answers[$i] = $answer;
        }
        return $question;
    }

    /**
     * Student text must be escaped in the feedback HTML.
     *
     * @covers \qtype_regexp\local\helper::find_closest
     */
    public function test_find_closest_escapes_student_text(): void {
        $question = $this->make_question(['The cat is black']);
        $closest = helper::find_closest($question, 'The cat <svg/onload=alert`1`>', false, false);
        $this->assertStringNotContainsString('<svg', $closest[3]);
        $this->assertStringContainsString('&lt;svg/onload=alert`1`&gt;', $closest[3]);
    }

    /**
     * Expansion of alternatives and permutations.
     *
     * @covers \qtype_regexp\local\helper::get_alternateanswers
     */
    public function test_get_alternateanswers(): void {
        $question = $this->make_question(["it's blue, white and red", "it's [[_blue_, _white_ and _red_]]"]);
        $alternates = helper::get_alternateanswers($question);
        $this->assertCount(6, $alternates[2]['answers']);
        $this->assertContains("it's red, white and blue", $alternates[2]['answers']);

        $question = $this->make_question(['cat', '[br]at']);
        $this->assertEquals(['bat', 'rat'], helper::get_alternateanswers($question)[2]['answers']);
    }

    /**
     * Blank removal.
     *
     * @covers \qtype_regexp\local\helper::remove_blanks
     */
    public function test_remove_blanks(): void {
        $this->assertSame('', helper::remove_blanks(null));
        $this->assertSame('a b c', helper::remove_blanks('  a  b   c '));
        $this->assertSame('à é', helper::remove_blanks('à  é'));
        // Very long input must be handled quickly (this used to take quadratic time).
        $start = microtime(true);
        $this->assertSame('x', helper::remove_blanks(str_repeat(' ', 500000) . 'x'));
        $this->assertLessThan(2, microtime(true) - $start);
    }

    /**
     * Permutation groups that are too large are rejected by validation.
     *
     * @covers \qtype_regexp\local\helper::check_permutations
     */
    public function test_check_permutations_limit(): void {
        $items = [];
        for ($i = 1; $i <= helper::MAX_PERMUTATION_ITEMS; $i++) {
            $items[] = "_w{$i}_";
        }
        $this->assertNull(helper::check_permutations('[[' . implode(' ', $items) . ']]'));
        $items[] = '_extra_';
        $this->assertNotEmpty(helper::check_permutations('[[' . implode(' ', $items) . ']]'));
    }

    /**
     * Index of the longest string.
     *
     * @covers \qtype_regexp\local\helper::get_max
     */
    public function test_get_max(): void {
        $this->assertSame(1, helper::get_max(['a', 'abc', 'abc', 'ab'], 0, 0));
        $this->assertSame(0, helper::get_max(['a'], 0, 0));
    }
}
