--TEST--
function jit assign dim op ref op data double release
--DESCRIPTION--
Found by php-jit-fuzzer; JIT bug, fails with the function JIT mode.
--EXTENSIONS--
opcache
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.jit=function
--FILE--
<?php
function f(int $k) {
    $x = new stdClass;
    $r = &$x;
    $arr = [];
    $arr[$k % 4] -= $x;
}
for ($i = 0; $i < 5; $i++) {
    try { f($i); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
}
echo "done\n";
--EXPECTF--

Warning: Undefined array key 0 in %s on line 6
Unsupported operand types: null - stdClass

Warning: Undefined array key 1 in %s on line 6
Unsupported operand types: null - stdClass

Warning: Undefined array key 2 in %s on line 6
Unsupported operand types: null - stdClass

Warning: Undefined array key 3 in %s on line 6
Unsupported operand types: null - stdClass

Warning: Undefined array key 0 in %s on line 6
Unsupported operand types: null - stdClass
done
