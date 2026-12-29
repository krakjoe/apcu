--TEST--
APC_ITER_NONE returns independent empty arrays across chunks
--INI--
apc.enabled=1
apc.enable_cli=1
--FILE--
<?php
apcu_store("one", 1);
apcu_store("two", 2);
$rows = iterator_to_array(new APCUIterator(null, APC_ITER_NONE, 1));
$rows["one"][] = 42;
var_dump(count($rows), $rows["one"], $rows["two"]);
?>
--EXPECT--
int(2)
array(1) {
  [0]=>
  int(42)
}
array(0) {
}
