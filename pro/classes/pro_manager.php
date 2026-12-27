<?php
/*   __________________________________________________
    |              on 2.0.12              |
    |__________________________________________________|
*/
 namespace local_aplcore\pro; defined("\x4d\x4f\x4f\104\x4c\x45\137\111\x4e\124\x45\x52\116\101\114") || die; require_once $CFG->dirroot . "\x2f\154\x6f\143\141\154\57\x61\160\x6c\x63\x6f\162\x65\57\160\x72\157\57\x6c\151\142\x2e\160\150\x70"; use local_aplcore\license_manager; final class pro_manager extends license_manager { public static $shortcomponent = "\154\157\143\141\154\x5f\141\160\154\x63\x6f\x72\145"; public static $component = "\154\157\143\x61\154\x5f\141\x70\x6c\143\157\x72\145"; public static $componentpath = "\x6c\157\143\x61\x6c\57\141\x70\154\x63\x6f\162\145"; public static $componentsettings = "\x6c\x6f\143\141\154\x5f\141\160\x6c\143\x6f\162\x65\x5f\x67\x65\x6e\145\162\141\154\163"; protected function __construct() { assert(1); } public static function instance() { goto TkoBV; TkoBV: static $lNnru; goto pVfJK; pF1_k: return $lNnru; goto VY8JZ; nULKL: $lNnru = new pro_manager(); goto oFZY0; oFZY0: dmdg8: goto pF1_k; pVfJK: if (!is_null($lNnru)) { goto dmdg8; } goto nULKL; VY8JZ: } }
