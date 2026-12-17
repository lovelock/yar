--TEST--
Check for yar concurrent client with tcp rpc (socket multi)
--SKIPIF--
<?php
if (!extension_loaded("yar")) {
    print "skip";
}
?>
--INI--
yar.packager=php
--FILE--
<?php
include "yar.inc";

yar_tcp_server_start();

$results = array();

function callback($return, $callinfo) {
    global $results;
    if ($callinfo) {
        $results[(int)$callinfo["sequence"]] = $return;
    }
}

Yar_Concurrent_Client::call(YAR_TCP_ADDRESS, "pow", array(2, 3));
Yar_Concurrent_Client::call(YAR_TCP_ADDRESS, "pow", array(3, 2));

Yar_Concurrent_Client::loop("callback");

ksort($results);
foreach ($results as $seq => $val) {
    echo "$seq: ";
    var_dump($val);
}
--CLEAN--
<?php
include 'yar.inc';
yar_server_cleanup();
?>
--EXPECTF--
1: int(8)
2: int(9)
