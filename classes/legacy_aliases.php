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
 * Aliases of the core classes that got a namespace after Moodle 4.1.
 * @package    local_aplcore
 * @author     Valery Fremaux <valery.fremaux@gmail.com>
 * @copyright  Valery Fremaux (https://www.activeprolearn.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_aplcore;

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter

/**
 * Gives the Moodle 4.1 classes the names they have in the next versions, so that the code shared
 * with the 4.5 branch (including the built pro sections) runs unchanged.
 */
class legacy_aliases {
    /** @var array For each file of lib, the Moodle 4.1 classes by their next name. */
    const ALIASES = [
        'externallib.php' => [
            'core_external\external_api' => 'external_api',
            'core_external\external_description' => 'external_description',
            'core_external\external_files' => 'external_files',
            'core_external\external_format_value' => 'external_format_value',
            'core_external\external_function_parameters' => 'external_function_parameters',
            'core_external\external_multiple_structure' => 'external_multiple_structure',
            'core_external\external_settings' => 'external_settings',
            'core_external\external_single_structure' => 'external_single_structure',
            'core_external\external_value' => 'external_value',
            'core_external\external_warnings' => 'external_warnings',
            'core_external\restricted_context_exception' => 'restricted_context_exception',
            'core_external\util' => 'external_util',
        ],
        'outputlib.php' => [
            'core\output\renderable' => 'renderable',
            'core\output\renderer_base' => 'renderer_base',
            'core\output\templatable' => 'templatable',
        ],
    ];

    /** @var bool $registered idempotency */
    private static $registered = false;

    /**
     * Register the class loader.
     */
    public static function register(): void {
        if (self::$registered) {
            return;
        }
        spl_autoload_register([self::class, 'load']);
        self::$registered = true;
    }

    /**
     * Define the aliases. (callback for spl_autoload_register)
     * All the aliases of a same file are defined at once, as a class name in a type hint is never autoloaded.
     *
     * @param string $classname Fully-qualified class name to load.
     */
    public static function load(string $classname): void {
        // The required files use this global at file level.
        global $CFG;

        foreach (self::ALIASES as $file => $aliases) {
            if (!isset($aliases[$classname])) {
                continue;
            }
            require_once($CFG->dirroot.'/lib/'.$file);
            foreach ($aliases as $alias => $original) {
                if (!class_exists($alias, false) && !interface_exists($alias, false)) {
                    class_alias($original, $alias);
                }
            }
        }
    }
}
