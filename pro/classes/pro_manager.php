<?php
/*   __________________________________________________
    |              on 2.0.12              |
    |__________________________________________________|
*/
 namespace local_aplcore\pro; defined("\x4d\x4f\x4f\x44\x4c\105\x5f\x49\116\124\x45\122\116\101\114") || die; require_once $CFG->dirroot . "\x2f\154\x6f\x63\141\154\57\141\160\x6c\x63\157\x72\x65\x2f\160\162\x6f\x2f\x6c\x69\142\x2e\x70\150\160"; use local_aplcore\license_manager; final class pro_manager extends license_manager { public static $shortcomponent = "\x6c\157\x63\x61\154\x5f\141\160\x6c\x63\157\x72\x65"; public static $component = "\154\157\143\141\x6c\137\x61\x70\154\x63\x6f\162\x65"; public static $componentpath = "\154\x6f\x63\x61\154\x2f\x61\x70\154\143\x6f\x72\145"; public static $componentsettings = "\x6c\157\143\x61\154\137\x61\x70\x6c\143\x6f\x72\x65\137\x67\x65\156\145\162\x61\154\163"; protected function __construct() { assert(1); } public static function instance() { goto OtbOr; nYFHk: if (!is_null($pBpnp)) { goto FK1Xo; } goto wP1qU; SXml9: FK1Xo: goto MkZlF; MkZlF: return $pBpnp; goto hv_um; OtbOr: static $pBpnp; goto nYFHk; wP1qU: $pBpnp = new pro_manager(); goto SXml9; hv_um: } }
