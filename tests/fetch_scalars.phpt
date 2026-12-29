--TEST--
Fetching inline values preserves types, success and hit counts
--INI--
apc.enabled=1
apc.enable_cli=1
--FILE--
<?php
foreach ([null, false, true, 42, 1.25, "value", [1]] as $value) {
    apcu_store("key", $value);
    $result = apcu_fetch("key", $ok);
    $info = apcu_key_info("key");
    if (!$ok || $result !== $value || $info["hits"] !== 1 || $info["refs"] !== 0) {
        var_dump($result, $ok, $info);
    }
}
apcu_delete("key");
var_dump(apcu_fetch("key", $ok), $ok);
?>
--EXPECT--
bool(false)
bool(false)
