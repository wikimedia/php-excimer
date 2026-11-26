--TEST--
Excimer objects cannot be cloned
--SKIPIF--
<?php if (!extension_loaded("excimer")) print "skip"; ?>
--FILE--
<?php
$profiler = new ExcimerProfiler;
$profiler->setEventType(EXCIMER_REAL);
$profiler->setPeriod(0.01);
$profiler->start();
while (!count($profiler->getLog())) {
	usleep(1000);
}
$profiler->stop();
$log = $profiler->getLog();

$objects = [
	new ExcimerTimer,
	$profiler,
	$log,
	$log[0],
];
foreach ($objects as $obj) {
	try {
		$copy = clone $obj;
		echo get_class($obj), ": cloned\n";
	} catch (Error $e) {
		echo get_class($obj), ": ", $e->getMessage(), "\n";
	}
}
--EXPECT--
ExcimerTimer: Trying to clone an uncloneable object of class ExcimerTimer
ExcimerProfiler: Trying to clone an uncloneable object of class ExcimerProfiler
ExcimerLog: Trying to clone an uncloneable object of class ExcimerLog
ExcimerLogEntry: Trying to clone an uncloneable object of class ExcimerLogEntry
