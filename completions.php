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

/**
 * The latest course completions of single participants, over all courses.
 *
 * The mail about a completed course only comes once everybody is done. This
 * page shows each completion as it happens, newest first, with its course,
 * and the certificate of that person where there is a template. Company and
 * order number are part of the course name, so on screen they need no column
 * of their own; the export and the search still have them.
 *
 * @package    local_coursesoverview
 * @copyright  2026 BSD GmbH
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_coursesoverview\certificate;
use local_coursesoverview\export;
use local_coursesoverview\helper;
use local_coursesoverview\output;
use local_coursesoverview\worktime;

/** Rows per page. */
const LOCAL_COURSESOVERVIEW_COMPLETIONS_PERPAGE = 50;

$download = optional_param('download', '', PARAM_ALPHA);
$search = trim(optional_param('search', '', PARAM_TEXT));
$days = optional_param('days', 30, PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);

$periods = [
    7 => get_string('completionslastdays', 'local_coursesoverview', 7),
    30 => get_string('completionslastdays', 'local_coursesoverview', 30),
    90 => get_string('completionslastdays', 'local_coursesoverview', 90),
    365 => get_string('completionslastdays', 'local_coursesoverview', 365),
    0 => get_string('all'),
];
if (!array_key_exists($days, $periods)) {
    $days = 30;
}

$filterparams = ['days' => $days];
if ($search !== '') {
    $filterparams['search'] = $search;
}

admin_externalpage_setup('localcoursesoverviewcompletions', '', $filterparams);

$pageurl = new moodle_url('/local/coursesoverview/completions.php', $filterparams);

// The completions themselves, of accounts that still exist.
$namefields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
$where = ['cc.timecompleted IS NOT NULL', 'u.deleted = 0', 'c.id <> :siteid'];
$params = ['siteid' => SITEID];
if ($days) {
    $where[] = 'cc.timecompleted >= :since';
    $params['since'] = usergetmidnight(time()) - ($days - 1) * DAYSECS;
}
if ($search !== '') {
    $like = [];
    foreach (['u.firstname', 'u.lastname', 'u.email', 'c.fullname', 'c.shortname', 'o.company', 'o.abnr'] as $i => $field) {
        $like[] = $DB->sql_like($field, ':search' . $i, false);
        $params['search' . $i] = '%' . $DB->sql_like_escape($search) . '%';
    }
    $where[] = '(' . implode(' OR ', $like) . ')';
}
$from = "FROM {course_completions} cc
         JOIN {user} u ON u.id = cc.userid
         JOIN {course} c ON c.id = cc.course
    LEFT JOIN {local_coursesoverview_order} o ON o.courseid = c.id
        WHERE " . implode(' AND ', $where);

$total = $DB->count_records_sql("SELECT COUNT(cc.id) $from", $params);
$select = "SELECT cc.id, cc.timecompleted, cc.course AS courseid, c.fullname AS coursename, c.shortname,
                  u.id AS userid, u.email, o.company, o.abnr, " . ltrim($namefields, ' ,');
$order = ' ORDER BY cc.timecompleted DESC, cc.id DESC';

if ($download) {
    $records = $DB->get_records_sql($select . ' ' . $from . $order, $params);
} else {
    $records = $DB->get_records_sql(
        $select . ' ' . $from . $order,
        $params,
        $page * LOCAL_COURSESOVERVIEW_COMPLETIONS_PERPAGE,
        LOCAL_COURSESOVERVIEW_COMPLETIONS_PERPAGE
    );
}

// Time spent in the course, for the rows at hand.
$times = worktime::seconds(array_map(function ($record) {
    return [$record->courseid, $record->userid];
}, array_values($records)));

// Excel, with everything the filter finds. Must run before any output is sent.
if ($download) {
    $rows = [];
    foreach ($records as $record) {
        $rows[] = ['values' => [
            userdate($record->timecompleted, '%d.%m.%Y %H:%M'),
            fullname($record),
            $record->email,
            $record->coursename,
            (string) $record->company,
            (string) $record->abnr,
            (int) round(($times[$record->courseid . '-' . $record->userid] ?? 0) / MINSECS) ?: '',
        ], 'bgcolor' => null];
    }
    $title = get_string('completions', 'local_coursesoverview');
    export::download($download, clean_filename($title), $title, [
        get_string('completionsdate', 'local_coursesoverview'),
        get_string('name'),
        get_string('email'),
        get_string('course'),
        get_string('ordercompany', 'local_coursesoverview'),
        get_string('orderabnr', 'local_coursesoverview'),
        get_string('completionsworktimeminutes', 'local_coursesoverview'),
    ], $rows, [[get_string('completionsperiod', 'local_coursesoverview'), $periods[$days]]]);
}

echo $OUTPUT->header();
echo html_writer::tag('p', get_string('completions_desc', 'local_coursesoverview'));

// Search and period, sent as a get form so that the view can be bookmarked.
$form = html_writer::start_tag('form', [
    'method' => 'get',
    'action' => $pageurl->out_omit_querystring(),
    'class' => 'coursesoverview-filters form-inline mb-3',
]);
$form .= html_writer::label(get_string('search'), 'coursesoverview-search', true, ['class' => 'mr-2 mb-2']);
$form .= html_writer::empty_tag('input', [
    'type' => 'text',
    'name' => 'search',
    'id' => 'coursesoverview-search',
    'value' => $search,
    'size' => 25,
    'class' => 'form-control mr-3 mb-2',
]);
$form .= html_writer::label(get_string('completionsperiod', 'local_coursesoverview'), 'coursesoverview-days', true, [
    'class' => 'mr-2 mb-2',
]);
$form .= html_writer::select($periods, 'days', $days, false, [
    'id' => 'coursesoverview-days',
    'class' => 'custom-select form-select mr-3 mb-2',
]);
$form .= html_writer::empty_tag('input', [
    'type' => 'submit',
    'value' => get_string('applyfilters', 'local_coursesoverview'),
    'class' => 'btn btn-primary mr-3 mb-2',
]);
$form .= html_writer::link($pageurl->out_omit_querystring(), get_string('reset'), ['class' => 'mb-2']);
$form .= html_writer::end_tag('form');
echo $form;

if (!$total) {
    echo html_writer::tag('p', get_string('completionsnone', 'local_coursesoverview'));
    echo $OUTPUT->footer();
    exit;
}

echo output::export_button($pageurl);
echo html_writer::tag('p', helper::counted('completionscount', $total));

// Profile links under the same rule as on the completion status.
$maylinkprofiles = has_capability('moodle/user:viewuseractivitiesreport', context_user::instance($USER->id));
$certificates = [];

$table = new html_table();
$table->attributes['class'] = 'generaltable ' . output::TABLE_CLASS;
$table->head = [
    get_string('completionsdate', 'local_coursesoverview'),
    get_string('name'),
    get_string('email'),
    get_string('course'),
    get_string('completionsworktime', 'local_coursesoverview'),
    '',
];
foreach ($records as $record) {
    $courseurl = new moodle_url('/local/coursesoverview/participants.php', ['courseid' => $record->courseid]);
    $name = s(fullname($record));
    if ($maylinkprofiles) {
        $profileurl = new moodle_url('/user/view.php', ['id' => $record->userid, 'course' => $record->courseid]);
        $name = html_writer::link($profileurl, $name);
    }
    if (!array_key_exists($record->courseid, $certificates)) {
        $certificates[$record->courseid] = certificate::available((int) $record->courseid);
    }
    $context = context_course::instance($record->courseid);

    $table->data[] = [
        userdate($record->timecompleted, '%d.%m.%Y, %H:%M'),
        $name,
        s($record->email),
        html_writer::link($courseurl, format_string($record->coursename, true, ['context' => $context])),
        worktime::format($times[$record->courseid . '-' . $record->userid] ?? 0),
        $certificates[$record->courseid] ? certificate::single_link((int) $record->courseid, (int) $record->userid) : '',
    ];
}

echo output::start_tables();
echo html_writer::table($table);
echo output::end_tables();
echo $OUTPUT->paging_bar($total, $page, LOCAL_COURSESOVERVIEW_COMPLETIONS_PERPAGE, $pageurl);

echo $OUTPUT->footer();
