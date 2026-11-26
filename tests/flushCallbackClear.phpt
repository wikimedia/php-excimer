--TEST--
Flush callback object that clears its own callback stays alive during the call
--SKIPIF--
<?php if (!extension_loaded("excimer")) print "skip"; ?>
--FILE--
<?php
class Handler {
	public static $destroyed = false;
	public $profiler;
	function __construct($profiler) {
		$this->profiler = $profiler;
	}
	function __destruct() {
		self::$destroyed = true;
	}
	function flush($log) {
		$this->profiler->clearFlushCallback();
		var_dump(self::$destroyed);
	}
}
$profiler = new ExcimerProfiler;
$profiler->setFlushCallback([new Handler($profiler), 'flush'], 1000000);
$profiler->flush();
var_dump(Handler::$destroyed);
--EXPECT--
bool(false)
bool(true)
