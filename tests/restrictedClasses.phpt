--TEST--
Excimer classes are final and not serializable
--SKIPIF--
<?php if (!extension_loaded("excimer")) print "skip"; ?>
--FILE--
<?php
$classes = ['ExcimerProfiler', 'ExcimerLog', 'ExcimerLogEntry', 'ExcimerTimer'];
foreach ($classes as $class) {
	$reflection = new ReflectionClass($class);
	echo "$class final: ", var_export($reflection->isFinal(), true), "\n";

	try {
		$reflection->newInstanceWithoutConstructor();
		echo "$class newInstanceWithoutConstructor: created\n";
	} catch (ReflectionException $e) {
		echo "$class newInstanceWithoutConstructor: refused\n";
	}

	// Depending on the PHP version, this throws or returns false
	try {
		$obj = @unserialize('O:' . strlen($class) . ':"' . $class . '":0:{}');
	} catch (Exception $e) {
		$obj = false;
	}
	if ($obj instanceof $class) {
		echo "$class unserialize: created\n";
	} else {
		echo "$class unserialize: refused\n";
	}
}

foreach ([new ExcimerProfiler, new ExcimerTimer] as $obj) {
	try {
		serialize($obj);
		echo get_class($obj), " serialize: serialized\n";
	} catch (Exception $e) {
		echo get_class($obj), " serialize: refused\n";
	}
}
--EXPECT--
ExcimerProfiler final: true
ExcimerProfiler newInstanceWithoutConstructor: refused
ExcimerProfiler unserialize: refused
ExcimerLog final: true
ExcimerLog newInstanceWithoutConstructor: refused
ExcimerLog unserialize: refused
ExcimerLogEntry final: true
ExcimerLogEntry newInstanceWithoutConstructor: refused
ExcimerLogEntry unserialize: refused
ExcimerTimer final: true
ExcimerTimer newInstanceWithoutConstructor: refused
ExcimerTimer unserialize: refused
ExcimerProfiler serialize: refused
ExcimerTimer serialize: refused
