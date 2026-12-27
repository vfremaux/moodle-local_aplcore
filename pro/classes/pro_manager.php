<?php
/*   __________________________________________________
    |              on 2.0.12              |
    |__________________________________________________|
*/
 namespace local_aplcore\pro; defined("\115\117\x4f\104\x4c\105\137\111\116\124\105\122\116\x41\x4c") || die; require_once $CFG->dirroot . "\57\x6c\x6f\143\x61\154\x2f\x61\x70\x6c\x63\157\162\x65\x2f\x70\162\157\x2f\x6c\151\142\x2e\x70\x68\160"; use local_aplcore\license_manager; final class pro_manager extends license_manager { public static $shortcomponent = "\x6c\157\x63\141\x6c\137\x61\160\154\x63\157\x72\x65"; public static $component = "\x6c\157\x63\x61\x6c\137\141\x70\x6c\x63\x6f\162\x65"; public static $componentpath = "\154\x6f\143\x61\154\57\141\160\154\143\x6f\x72\x65"; public static $componentsettings = "\x6c\x6f\143\x61\x6c\137\141\160\x6c\143\157\x72\145\x5f\147\x65\x6e\145\162\141\154\163"; protected function __construct() { assert(1); } public static function instance() { goto y9Gif; y9Gif: static $wG_wJ; goto wcSZL; WbAgD: tzxib: goto dlUNW; dlUNW: return $wG_wJ; goto LHgOv; WDuJL: $wG_wJ = new pro_manager(); goto WbAgD; wcSZL: if (!is_null($wG_wJ)) { goto tzxib; } goto WDuJL; LHgOv: } }
