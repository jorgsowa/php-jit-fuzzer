--TEST--
function jit fe fetch stale cv type tag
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
function f() {
    $n = 5;
    $r = &$n;
    for ($i = 0; $i < 1; $i++);
    foreach ([1] as $i) {
        var_dump($i + $n);
    }
}
f();
--EXPECT--
int(6)
