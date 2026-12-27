<?php
// This file is part of Moogwai - private project

namespace local_aplcore\moogwai\form\elements;

use HTML_QuickForm_input;
use local_aplcore\moogwai\core\output\templatable;
use core\output\renderer_base;
use MoodleQuickForm;

defined('MOODLE_INTERNAL') || die();

// Abusive PSR12 rule : adds useless spaces in string concatenation.
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceBefore
// phpcs:disable PSR12.Operators.OperatorSpacing.NoSpaceAfter
// phpcs:disable moodle.Commenting.ValidTags.Invalid

global $CFG;

require_once('HTML/QuickForm/text.php');

/**
 * simplecaptcha type form element
 *
 * HTML class for a simple captcha type element.
 * This element will NOT rely on Google's recaptcha.
 *
 * @package   core_form
 */
class simplecaptcha extends HTML_QuickForm_input implements templatable {

    use templatable_form_element {
        export_for_template as export_for_template_base;
    }

    /** @var string html for help button, if empty then no help */
    public $_helpbutton = '';

    /**
     * constructor
     *
     * @param string $elementname (optional) name of the simmple captcha element
     * @param string $elementlabel (optional) label for simple captcha element
     * @param mixed $attributes (optional) Either a typical HTML attribute string
     *              or an associative array
     */
    public function __construct($elementname = null, $elementlabel = null, $attributes = null) {
        parent::__construct($elementname, $elementlabel, $attributes);
        $this->_type = 'simplecaptcha';
    }

    /**
     * Returns the reCAPTCHA element in HTML
     *
     * @return string The HTML to render
     */
    public function toHtml() {
        global $CFG;
        require_once($CFG->dirroot.'/local/aplcore/moogwai/simplecaptchalib.php');

        $size = $this->getAttribute('size') ?? $CFG->simplecaptchastrength ?? 5;

        $html = '<div class="d-flex">';
        $html .= '<div class="row  align-items-center">';
        $html .= '<div class="col" id="'.$this->getName().'-challenge">'.simplecaptcha_get_challenge_html().'</div>';
        $html .= '<div class="col"><input class="form-control" type="text" name="'.$this->getName().'" size="'.$size.'"></div>';
        $html .= '<div class="col">';
        $html .= '<button class="btn btn-secondary simplecaptcha-updater" id="'.$this->getName().'-reload">';
        $html .= get_string('reload').'</button></div>';
        $html .= '</div>';
        $html .= '</div>';
        return $html;
    }

    /**
     * get html for help button
     *
     * @return string html for help button
     */
    public function getHelpButton() {
        return $this->_helpbutton;
    }

    /**
     * Checks captcha response.
     *
     * @param string $responsestr
     * @return bool
     */
    public function verify($responsestr) {
        global $CFG;
        require_once($CFG->dirroot.'/local/aplcore/moogwai/simplecaptchalib.php');

        $response = simplecaptcha_check_response($responsestr);
        if (!$response['isvalid']) {
            $attributes = $this->getAttributes();
            $attributes['error_message'] = $response['error'];
            $this->setAttributes($attributes);
            return $response['error'];
        }
        return true;
    }

    /**
     * Exports the element data for its template.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output) {
        $context = $this->export_for_template_base($output);
        $context['html'] = $this->toHtml();
        return $context;
    }

    /**
     * Get force LTR option.
     *
     * @return bool
     * @SuppressWarnings(PHPMD.BooleanGetMethodName)
     */
    public function get_force_ltr() {
        return true;
    }

}

MoodleQuickForm::registerElementType(
    'simplecaptcha',
    $CFG->dirroot.'/local/aplcore/classes/moogwai/form/elements/simplecaptcha.class.php',
    '\\local_aplcore\\moogwai\\form\\elements\\simplecaptcha'
);
