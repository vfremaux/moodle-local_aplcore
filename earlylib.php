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
 * Early library, included by local/libloader.php from config.php, before lib/setup.php.
 *
 * Moodle 4.1 has no hook API, so the "pro" class loader can not be registered by db/hooks.php.
 *
 * @package    local_aplcore
 * @author     Valery Fremaux <valery.fremaux@gmail.com>
 * @copyright  Valery Fremaux (https://www.activeprolearn.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

// This file is loaded before Moodle is set up.
// phpcs:disable moodle.Files.MoodleInternal.MoodleInternalGlobalState

defined('MOODLE_EARLY_INTERNAL') || defined('MOODLE_INTERNAL') || die();

require_once(__DIR__.'/classes/pro_autoloader.php');
require_once(__DIR__.'/classes/legacy_aliases.php');

\local_aplcore\pro_autoloader::register();
\local_aplcore\legacy_aliases::register();
