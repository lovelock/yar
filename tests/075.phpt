--TEST--
Yar_Concurrent_Client TCP multi - large payload integrity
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

function cb($return, $callinfo) {
    global $results;
    if ($callinfo) {
        $results[(int)$callinfo["sequence"]] = $return;
    }
}

/* ~64KB 字符串,远超 1280 收发缓冲,强制多次 epoll io 往返 */
$big_a = str_repeat("A", 65536);
$big_b = str_repeat("B", 65536);

Yar_Concurrent_Client::call(YAR_TCP_ADDRESS, "str_echo", array($big_a));
Yar_Concurrent_Client::call(YAR_TCP_ADDRESS, "str_echo", array($big_b));

Yar_Concurrent_Client::loop("cb");

ksort($results);
echo strlen($results[1]) . " " . ($results[1] === $big_a ? "a-ok" : "a-bad") . "\n";
echo strlen($results[2]) . " " . ($results[2] === $big_b ? "b-ok" : "b-bad") . "\n";
--CLEAN--
<?php
include 'yar.inc';
yar_server_cleanup();
?>
--EXPECTF--
65536 a-ok
65536 b-ok
