<?php
/*   __________________________________________________
    |              on 2.0.12              |
    |__________________________________________________|
*/
 namespace local_aplcore\pro; defined("\x4d\x4f\x4f\104\114\105\137\111\116\124\x45\x52\116\x41\114") || die; require_once $CFG->dirroot . "\57\x6c\157\x63\141\x6c\57\141\160\x6c\143\x6f\x72\x65\x2f\x70\162\x6f\x2f\x6c\151\142\x2e\x70\x68\x70"; use local_aplcore\license_manager; final class pro_manager extends license_manager { public static $shortcomponent = "\154\x6f\143\141\154\x5f\x61\160\154\x63\x6f\x72\x65"; public static $component = "\154\x6f\x63\x61\x6c\x5f\141\x70\x6c\143\157\162\x65"; public static $componentpath = "\154\157\143\x61\154\57\141\160\x6c\143\157\x72\145"; public static $componentsettings = "\154\157\x63\x61\x6c\x5f\x61\x70\x6c\143\x6f\x72\x65\137\147\x65\x6e\145\162\141\x6c\163"; protected function __construct() { assert(1); } public static function instance() { goto nh_ma; x9IbA: TmLJe: goto Pe6Ks; B_2f_: $e27aV = new pro_manager(); goto x9IbA; EaMvW: if (!is_null($e27aV)) { goto TmLJe; } goto B_2f_; nh_ma: static $e27aV; goto EaMvW; Pe6Ks: return $e27aV; goto r1wmU; r1wmU: } }
