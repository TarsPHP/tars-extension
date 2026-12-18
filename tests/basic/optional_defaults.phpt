--TEST--
Optional scalar defaults are omitted and restored only for annotated bindings
--SKIPIF--
<?php
if (!extension_loaded("phptars") || PHP_MAJOR_VERSION < 7) die("skip requires PHP 7+ and phptars");
?>
--INI--
error_reporting=22527
--FILE--
<?php
class DefaultsProbe extends TARS_Struct {
    public $priority = 5;
    public $label = "a";

    public function __construct($annotated) {
        $fields = [
            0 => ['name'=>'priority', 'required'=>false, 'type'=>TARS::INT32],
            1 => ['name'=>'label', 'required'=>false, 'type'=>TARS::STRING],
        ];
        if ($annotated) {
            $fields[0]['default'] = 5;
            $fields[1]['default'] = "a";
        }
        parent::__construct('DefaultsProbe', $fields);
    }
}
$old = new DefaultsProbe(false);
$new = new DefaultsProbe(true);
$explicit = TUPAPI::putStruct(0, $old, 1);
$omitted = TUPAPI::putStruct(0, $new, 1);
echo bin2hex($explicit), " ", bin2hex($omitted), "\n";
$new->priority = 0;
$new->label = "";
$zero = TUPAPI::putStruct(0, $new, 1);
echo bin2hex($zero), "\n";
foreach ([$explicit, $zero, $omitted] as $raw) {
    echo serialize(TUPAPI::getStruct(0, $new, $raw, true, 1)), "\n";
}
echo serialize(TUPAPI::getStruct(0, $old, $omitted, true, 1)), "\n";
?>
--EXPECT--
0a00051601610b 0a0b
0a0c16000b
a:2:{s:8:"priority";i:5;s:5:"label";s:1:"a";}
a:2:{s:8:"priority";i:0;s:5:"label";s:0:"";}
a:2:{s:8:"priority";i:5;s:5:"label";s:1:"a";}
a:0:{}
