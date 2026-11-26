--TEST--
Timer callback object that clears its own callback stays alive during the call
--SKIPIF--
<?php if (!extension_loaded("excimer")) print "skip"; ?>
--FILE--
<?php
class Handler {
	public static $destroyed = false;
	public static $called = false;
	public $timer;
	function __destruct() {
		self::$destroyed = true;
	}
	function event($count) {
		self::$called = true;
		$this->timer->setCallback(null);
		var_dump(self::$destroyed);
	}
}
$handler = new Handler;
$timer = new ExcimerTimer;
$handler->timer = $timer;
$timer->setCallback([$handler, 'event']);
unset($handler);
$timer->setInterval(0.001);
$timer->start();
$end = microtime(true) + 5;
while (!Handler::$called && microtime(true) < $end) {
	usleep(1000);
}
var_dump(Handler::$destroyed);
--EXPECT--
bool(false)
bool(true)
