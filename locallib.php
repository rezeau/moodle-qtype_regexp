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
 * Backwards-compatible global functions for the regexp question type.
 *
 * The code now lives in {@see \qtype_regexp\local\helper}. These wrappers are kept because the
 * qbehaviour_regexpadaptivewithhelp and qbehaviour_regexpadaptivewithhelpnopenalty plugins, and
 * possibly other code (e.g. Cloze integration), call them directly. New code should call the helper class.
 *
 * Each wrapper is only declared if no other plugin has already declared a function with the same name,
 * so that a name clash cannot take the site down with a fatal "Cannot redeclare" error.
 *
 * @package    qtype_regexp
 * @copyright  Joseph REZEAU
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_regexp\local\helper;

if (!function_exists('expand_regexp')) {
    /**
     * Expand a regular expression into the list of strings it accepts.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::expand_regexp() instead.
     * @param mixed $myregexp
     * @return mixed
     */
    function expand_regexp($myregexp) {
        return helper::expand_regexp($myregexp);
    }
}

if (!function_exists('is_nested_ors')) {
    /**
     * Find the first nested set of alternatives.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::is_nested_ors() instead.
     * @param mixed $mystring
     * @return mixed
     */
    function is_nested_ors($mystring) {
        return helper::is_nested_ors($mystring);
    }
}

if (!function_exists('is_parents')) {
    /**
     * Find nested parentheses.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::is_parents() instead.
     * @param mixed $myregexp
     * @return mixed
     */
    function is_parents($myregexp) {
        return helper::is_parents($myregexp);
    }
}

if (!function_exists('find_nested_ors')) {
    /**
     * Flatten nested alternatives.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::find_nested_ors() instead.
     * @param mixed $myregexp
     * @return mixed
     */
    function find_nested_ors($myregexp) {
        return helper::find_nested_ors($myregexp);
    }
}

if (!function_exists('find_ors')) {
    /**
     * Expand alternatives.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::find_ors() instead.
     * @param mixed $mystring
     * @return mixed
     */
    function find_ors($mystring) {
        return helper::find_ors($mystring);
    }
}

if (!function_exists('expand_ors')) {
    /**
     * Expand a chunk containing one set of alternatives.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::expand_ors() instead.
     * @param mixed $plainparts
     * @param mixed $plainors
     * @return mixed
     */
    function expand_ors($plainparts, $plainors) {
        return helper::expand_ors($plainparts, $plainors);
    }
}

if (!function_exists('index_plain_parts')) {
    /**
     * Index plain parts.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::index_plain_parts() instead.
     * @param mixed $mystring
     * @param mixed $plainparts
     * @return mixed
     */
    function index_plain_parts($mystring, $plainparts) {
        return helper::index_plain_parts($mystring, $plainparts);
    }
}

if (!function_exists('index_ors')) {
    /**
     * Index alternatives.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::index_ors() instead.
     * @param mixed $mystring
     * @param mixed $plainors
     * @return mixed
     */
    function index_ors($mystring, $plainors) {
        return helper::index_ors($mystring, $plainors);
    }
}

if (!function_exists('check_beginning')) {
    /**
     * Longest common beginning of a response and an answer.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::check_beginning() instead.
     * @param mixed $guess
     * @param mixed $answer
     * @param mixed $ignorecase
     * @return mixed
     */
    function check_beginning($guess, $answer, $ignorecase) {
        return helper::check_beginning($guess, $answer, $ignorecase);
    }
}

if (!function_exists('get_closest')) {
    /**
     * Closest correct answer to a response.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::get_closest() instead.
     * @param mixed $guess
     * @param mixed $answers
     * @param mixed $ignorecase
     * @param mixed $ishint
     * @return mixed
     */
    function get_closest($guess, $answers, $ignorecase, $ishint) {
        return helper::get_closest($guess, $answers, $ignorecase, $ishint);
    }
}

if (!function_exists('find_closest')) {
    /**
     * Closest correct answer for a question.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::find_closest() instead.
     * @param mixed $question
     * @param mixed $currentanswer
     * @param mixed $correctresponse
     * @param mixed $hintadded
     * @return mixed
     */
    function find_closest($question, $currentanswer, $correctresponse = false, $hintadded = false) {
        return helper::find_closest($question, $currentanswer, $correctresponse, $hintadded);
    }
}

if (!function_exists('remove_blanks')) {
    /**
     * Remove extra blank spaces.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::remove_blanks() instead.
     * @param mixed $text
     * @return mixed
     */
    function remove_blanks($text) {
        return helper::remove_blanks($text);
    }
}

if (!function_exists('check_my_parens')) {
    /**
     * Check parentheses and square brackets are balanced.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::check_my_parens() instead.
     * @param mixed $myregexp
     * @param mixed $markedline
     * @return mixed
     */
    function check_my_parens($myregexp, $markedline) {
        return helper::check_my_parens($myregexp, $markedline);
    }
}

if (!function_exists('check_balanced')) {
    /**
     * Check brackets of one type are balanced.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::check_balanced() instead.
     * @param mixed $bracketstype
     * @param mixed $tags
     * @param mixed $markedline
     * @return mixed
     */
    function check_balanced($bracketstype, $tags, $markedline) {
        return helper::check_balanced($bracketstype, $tags, $markedline);
    }
}

if (!function_exists('check_unescaped_metachars')) {
    /**
     * Detect unescaped metacharacters.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::check_unescaped_metachars() instead.
     * @param mixed $myregexp
     * @param mixed $markedline
     * @return mixed
     */
    function check_unescaped_metachars($myregexp, $markedline) {
        return helper::check_unescaped_metachars($myregexp, $markedline);
    }
}

if (!function_exists('splitstring')) {
    /**
     * Split a long string into chunks.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::splitstring() instead.
     * @param mixed $longstring
     * @param mixed $maxlen
     * @return mixed
     */
    function splitstring($longstring, $maxlen = 75) {
        return helper::splitstring($longstring, $maxlen);
    }
}

if (!function_exists('get_alternateanswers')) {
    /**
     * Get all alternate answers of a question.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::get_alternateanswers() instead.
     * @param mixed $question
     * @return mixed
     */
    function get_alternateanswers($question) {
        return helper::get_alternateanswers($question);
    }
}

if (!function_exists('check_permutations')) {
    /**
     * Validate permutation syntax.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::check_permutations() instead.
     * @param mixed $ans
     * @return mixed
     */
    function check_permutations($ans) {
        return helper::check_permutations($ans);
    }
}

if (!function_exists('has_permutations')) {
    /**
     * Expand permutations.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::has_permutations() instead.
     * @param mixed $ans
     * @return mixed
     */
    function has_permutations($ans) {
        return helper::has_permutations($ans);
    }
}

if (!function_exists('get_max')) {
    /**
     * Index of the longest string.
     *
     * @deprecated since plugin release 5.3.0 use \qtype_regexp\local\helper::get_max() instead.
     * @param mixed $array
     * @param mixed $cur
     * @param mixed $curmax
     * @return mixed
     */
    function get_max($array, $cur = 0, $curmax = 0) {
        return helper::get_max($array, $cur, $curmax);
    }
}
