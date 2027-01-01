--TEST--
APCUIterator: apcu_delete() takes the position of the iterator into account
--SKIPIF--
<?php require_once(dirname(__FILE__) . '/skipif.inc'); ?>
--INI--
apc.enabled=1
apc.enable_cli=1
apc.shm_size=1M
--FILE--
<?php

// generate test entries
for ($i = 0; $i < 3; $i++) {
  apcu_store("key$i", $i);
}

// create iterator and save the key of the 1st entry
$it = new APCuIterator();
$key = $it->key();

// go to the next entry and delete everything from this entry onwards (skip 1st entry)
$it->next();
apcu_delete($it);

// check if 1st entry still exists
var_dump(apcu_exists($key));

// ensure that only one entry exists
var_dump(apcu_cache_info(true)['num_entries']);

?>
===DONE===
--EXPECT--
bool(true)
int(1)
===DONE===
