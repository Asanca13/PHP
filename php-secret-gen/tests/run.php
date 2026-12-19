<?php

declare(strict_types=1);

require __DIR__ . '/../src/Generator.php';

use SecretGen\Generator;

$g = new Generator();
$failures = 0;

function check(string $name, bool $ok): void
{
    global $failures;
    echo ($ok ? 'PASS' : 'FAIL') . '  ' . $name . PHP_EOL;
    if (!$ok) {
        $failures++;
    }
}

// Length is respected
check('password has requested length', strlen($g->password(24)) === 24);

// Every enabled class appears (run many times to catch rare misses)
$allClasses = true;
for ($i = 0; $i < 200; $i++) {
    $p = $g->password(8);
    if (!preg_match('/[a-z]/', $p) || !preg_match('/[A-Z]/', $p)
        || !preg_match('/\d/', $p) || !preg_match('/[^a-zA-Z0-9]/', $p)) {
        $allClasses = false;
        break;
    }
}
check('every enabled class is always present', $allClasses);

// Options turn classes off
check('no symbols option', preg_match('/^[a-zA-Z0-9]+$/', $g->password(40, false)) === 1);
check('no digits option', preg_match('/\d/', $g->password(40, true, false)) === 0);
check('no uppercase option', preg_match('/[A-Z]/', $g->password(40, true, true, false)) === 0);

// Passphrase
check('passphrase word count', count(explode('-', $g->passphrase(5))) === 5);
check('passphrase custom separator', str_contains($g->passphrase(3, '.'), '.'));

// Bad input throws
$threw = false;
try {
    $g->password(2);
} catch (InvalidArgumentException $e) {
    $threw = true;
}
check('too-short length throws', $threw);

$threw = false;
try {
    $g->passphrase(1);
} catch (InvalidArgumentException $e) {
    $threw = true;
}
check('too-few words throws', $threw);

// Outputs vary
check('passwords are not identical', $g->password(20) !== $g->password(20));

echo PHP_EOL . ($failures === 0 ? 'All tests passed.' : "$failures test(s) failed.") . PHP_EOL;
exit($failures === 0 ? 0 : 1);
