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
 * Redirects to the external documentation of a plugin.
 *
 * @package local_aplcore
 * @author Valery Fremaux valery.fremaux@gmail.com
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @copyright   2026 Valery Fremaux (https://www.activeprolearn.com)
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

require('../../config.php');
require_once($CFG->dirroot.'/local/aplcore/apldoclib.php');

$url = required_param('url', PARAM_URL);

require_login();

// Never redirect elsewhere than to the configured documentation site.
if (!local_aplcore_is_doc_url($url)) {
    throw new moodle_exception('invalidurl', 'error');
}

redirect($url);
