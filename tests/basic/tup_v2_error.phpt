--TEST--
A TUP v2 error carries an empty attribute map and a nonzero status
--FILE--
<?php
$packet = TUPAPI::encode(2, 42, "Demo.Obj", "probe", 0, 0, 1000, [], ["STATUS_RESULT_CODE" => "-1"], []);
$decoded = TUPAPI::decodeReqPacket($packet);
var_dump($decoded['iVersion'], $decoded['iRequestId'], $decoded['status']['STATUS_RESULT_CODE'], bin2hex($decoded['sBuffer']));
?>
--EXPECT--
int(2)
int(42)
string(2) "-1"
string(4) "080c"
