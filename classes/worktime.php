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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_coursesoverview;

/**
 * How long somebody spent in a course.
 *
 * The time the learning packages report, all attempts together, plus the
 * duration of finished test attempts. A learning package counts the time its
 * window was open, so somebody who leaves it open over lunch looks slow; the
 * figure tells the order of magnitude, not the minute.
 *
 * @package    local_coursesoverview
 * @copyright  2026 BSD GmbH
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class worktime {
    /** @var int how many people go into one query */
    const CHUNK = 500;

    /**
     * The time of people in courses.
     *
     * @param array $pairs list of [courseid, userid]
     * @return int[] "courseid-userid" => seconds, only for pairs with some time
     */
    public static function seconds(array $pairs): array {
        global $DB;

        $wanted = [];
        $courses = [];
        $users = [];
        foreach ($pairs as [$courseid, $userid]) {
            $wanted[$courseid . '-' . $userid] = true;
            $courses[(int) $courseid] = true;
            $users[(int) $userid] = true;
        }
        if (!$wanted) {
            return [];
        }

        $times = [];
        [$coursein, $courseparams] = $DB->get_in_or_equal(array_keys($courses), SQL_PARAMS_NAMED, 'c');
        [$elementin, $elementparams] = $DB->get_in_or_equal(['cmi.core.total_time', 'cmi.total_time'], SQL_PARAMS_NAMED, 'e');

        foreach (array_chunk(array_keys($users), self::CHUNK) as $chunk) {
            [$userin, $userparams] = $DB->get_in_or_equal($chunk, SQL_PARAMS_NAMED, 'u');

            $rs = $DB->get_recordset_sql(
                "SELECT v.id, a.userid, s.course, v.value
                   FROM {scorm_attempt} a
                   JOIN {scorm} s ON s.id = a.scormid
                   JOIN {scorm_scoes_value} v ON v.attemptid = a.id
                   JOIN {scorm_element} e ON e.id = v.elementid
                  WHERE e.element $elementin AND a.userid $userin AND s.course $coursein",
                $elementparams + $userparams + $courseparams
            );
            foreach ($rs as $row) {
                $key = $row->course . '-' . $row->userid;
                if (isset($wanted[$key])) {
                    $times[$key] = ($times[$key] ?? 0) + self::duration((string) $row->value);
                }
            }
            $rs->close();

            $rs = $DB->get_recordset_sql(
                "SELECT qa.id, qa.userid, q.course, qa.timefinish - qa.timestart AS seconds
                   FROM {quiz_attempts} qa
                   JOIN {quiz} q ON q.id = qa.quiz
                  WHERE qa.state = 'finished' AND qa.preview = 0 AND qa.timefinish > qa.timestart
                        AND qa.userid $userin AND q.course $coursein",
                $userparams + $courseparams
            );
            foreach ($rs as $row) {
                $key = $row->course . '-' . $row->userid;
                if (isset($wanted[$key])) {
                    $times[$key] = ($times[$key] ?? 0) + (int) $row->seconds;
                }
            }
            $rs->close();
        }

        return array_map('intval', array_map('round', $times));
    }

    /**
     * Seconds of a SCORM duration.
     *
     * @param string $value "0001:23:45.67" in SCORM 1.2, "PT1H23M45.67S" in SCORM 2004
     * @return float zero when it is neither
     */
    public static function duration(string $value): float {
        $value = trim($value);
        if (preg_match('/^(\d+):(\d{1,2}):(\d{1,2}(?:\.\d+)?)$/', $value, $m)) {
            return $m[1] * 3600 + $m[2] * 60 + (float) $m[3];
        }
        $pattern = '/^P(?:(\d+)Y)?(?:(\d+)M)?(?:(\d+)D)?(?:T(?:(\d+)H)?(?:(\d+)M)?(?:(\d+(?:\.\d+)?)S)?)?$/';
        if (preg_match($pattern, $value, $m)) {
            return ((int) ($m[3] ?? 0)) * DAYSECS + ((int) ($m[4] ?? 0)) * HOURSECS + ((int) ($m[5] ?? 0)) * MINSECS
                + (float) ($m[6] ?? 0);
        }

        return 0.0;
    }

    /**
     * A time for the screen: "37 min" or "1:05 h".
     *
     * @param int $seconds
     * @return string a dash for no time at all
     */
    public static function format(int $seconds): string {
        if ($seconds <= 0) {
            return '—';
        }
        $minutes = max(1, (int) round($seconds / MINSECS));

        return $minutes >= 60
            ? sprintf('%d:%02d h', intdiv($minutes, 60), $minutes % 60)
            : $minutes . ' min';
    }
}
