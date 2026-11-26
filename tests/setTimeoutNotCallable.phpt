--TEST--
excimer_set_timeout() with a callback that is not callable
--SKIPIF--
<?php if (!extension_loaded("excimer")) print "skip"; ?>
--FILE--
<?php
var_dump(@excimer_set_timeout('', 0));
var_dump(@excimer_set_timeout('not_a_function', 0.01));
echo "OK\n";
--EXPECT--
NULL
NULL
OK
