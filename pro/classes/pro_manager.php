<?php
/*   __________________________________________________
    |              on 2.0.12              |
    |__________________________________________________|
*/
 namespace local_aplcore\pro; defined("\115\117\x4f\x44\x4c\x45\137\111\x4e\124\x45\122\x4e\101\114") || die; require_once $CFG->dirroot . "\57\x6c\x6f\143\x61\x6c\57\x61\x70\x6c\143\x6f\x72\x65\57\x70\162\x6f\x2f\154\151\x62\x2e\160\x68\x70"; use local_aplcore\license_manager; final class pro_manager extends license_manager { public static $shortcomponent = "\x6c\x6f\x63\x61\154\x5f\141\x70\x6c\x63\x6f\162\145"; public static $component = "\154\x6f\143\x61\154\x5f\x61\160\x6c\x63\x6f\x72\x65"; public static $componentpath = "\154\157\143\x61\154\57\x61\x70\x6c\x63\x6f\x72\x65"; public static $componentsettings = "\x6c\x6f\x63\141\154\137\141\x70\x6c\143\157\162\145\x5f\147\145\x6e\x65\162\141\x6c\163"; protected function __construct() { assert(1); } public static function instance() { goto MEN4V; kw10m: Z1ybE: goto mRGdk; WMQIZ: if (!is_null($QV1KZ)) { goto Z1ybE; } goto PoPqK; MEN4V: static $QV1KZ; goto WMQIZ; mRGdk: return $QV1KZ; goto L95oE; PoPqK: $QV1KZ = new pro_manager(); goto kw10m; L95oE: } }
