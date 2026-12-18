--TEST--
Numeric vector packing keeps full-width values separate from the byte buffer
--SKIPIF--
<?php if (!extension_loaded('phptars') || PHP_INT_SIZE < 8) die('skip needs 64-bit phptars'); ?>
--INI--
error_reporting=22527
--FILE--
<?php
foreach ([TARS::INT32 => [-12345, 0, 2147483647], TARS::INT64 => [-9000000000999, 5000000000],
          TARS::FLOAT => [1.25, -2.5], TARS::DOUBLE => [-7.25, 123456.125]] as $type => $values) {
    $v = new TARS_Vector($type);
    foreach ($values as $value) $v->pushBack($value);
    $buf = TUPAPI::putVector(1, $v, 1);
    var_dump(TUPAPI::getVector(1, $v, $buf, true, 1) === $values);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
