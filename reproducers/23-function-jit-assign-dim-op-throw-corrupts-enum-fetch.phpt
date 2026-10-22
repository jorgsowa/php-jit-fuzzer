--TEST--
function jit assign dim op throw corrupts enum fetch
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
enum E: int { case C = 7; }
function f0($a) {
    $arr = ['1' => 'one'];
    for ($i = 0; $i < 20; $i++) {
        $arr[$i % 4] <<= ($a ? $y : 1);
        $arr[] = E::C->value;
    }
}
for ($r = 0; $r < 3; $r++) {
    try { f0(null); } catch (\Throwable $e) { echo $e->getMessage(), "\n"; }
}
--EXPECTF--

Warning: Undefined array key 0 in %s on line 6
Unsupported operand types: string << int

Warning: Undefined array key 0 in %s on line 6
Unsupported operand types: string << int

Warning: Undefined array key 0 in %s on line 6
Unsupported operand types: string << int
