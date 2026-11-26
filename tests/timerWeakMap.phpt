--TEST--
ExcimerTimer is removed from a WeakMap when it is freed
--SKIPIF--
<?php if (!extension_loaded("excimer") || PHP_VERSION_ID < 80000) print "skip"; ?>
--FILE--
<?php
$map = new WeakMap;
$timer = new ExcimerTimer;
$map[$timer] = 1;
unset($timer);
var_dump(count($map));
--EXPECT--
int(0)
