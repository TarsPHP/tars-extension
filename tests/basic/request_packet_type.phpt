--TEST--
decodeReqPacket preserves normal and one-way packet types
--FILE--
<?php
foreach ([0, 1] as $kind) {
    $packet = TUPAPI::encode(1, 42, "InteropTest.ComplexServer.ComplexObj", "echoScalars", $kind, 0, 1000, [], [], []);
    var_dump(TUPAPI::decodeReqPacket($packet)['cPacketType']);
}
?>
--EXPECT--
int(0)
int(1)
