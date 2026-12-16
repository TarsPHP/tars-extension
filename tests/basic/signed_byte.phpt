--TEST--
Compact signed integers keep their sign when plain char is unsigned
--FILE--
<?php
foreach (['Short', 'Int32', 'Int64'] as $type) {
    $put = 'put'.$type;
    $get = 'get'.$type;
    foreach ([-128, -99, -1, 0, 127, 128] as $value) {
        $bytes = TUPAPI::$put(1, $value, 1);
        if (TUPAPI::$get(1, $bytes, true, 1) !== $value) throw new Exception($type);
    }
}
echo "ok\n";
?>
--EXPECT--
ok
