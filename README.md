# php-jit-fuzzer

Bugs found by differential fuzzing of the PHP JIT. Each program runs with `opcache.jit=off` (opcache and optimizer on) and under one or more JIT modes. Any difference in output, exit status, assertions, sanitizer reports or leak reports is a finding.

## Structure

- `findings/README.md`: the list of findings by category, with the affected JIT mode, the first affected PHP version and the cause where known.
- `findings/NN-<mode>-<summary>/repro.php`: a minimal reproducer for each finding.
- `findings/raw*/<kind>-<hash>/`: raw fuzzer cases, where `<kind>` is `output`, `leak` or `crash`. Each holds the generated `test.php`, its `reduced.php`, the output of every mode (`out.<mode>.txt`) and the mismatch summary (`info.txt`).
- `reproducers/NN-*.phpt`: upstream-style tests for confirmed findings. `--EXPECT--` holds the correct output and `--INI--` the settings that break it. Set `opcache.jit=off` in `--INI--` for an optimizer bug and a JIT mode for a JIT bug. A `--SKIPIF--` limits it to the PHP versions it applies to, e.g. `<?php if (PHP_VERSION_ID < 80500) die("skip PHP 8.5+"); ?>`.

The `Verify reproducers` workflow runs each reproducer on debug builds of `PHP-8.4`, `PHP-8.5`, `PHP-8.6` and `master` in three tiers: `vm` (no opcache), `opcache` (`opcache.jit=off`) and `jit` (`--INI--` as written). The `vm` run must match `--EXPECT--`, and the report shows which tier breaks it. The workflow fails while any reproducer still breaks PHP, so a reproducer that starts passing shows its bug was fixed.
