<?php
declare(strict_types=1);
/** Run: php marketing-site/tests/run.php */

putenv('PP_CONFIG=' . __DIR__ . '/fixtures/config.php');
set_error_handler(function (int $no, string $str, string $file, int $line): bool {
    throw new ErrorException($str, 0, $no, $file, $line);
});
$_SERVER['HTTP_HOST'] = 'localhost';

require dirname(__DIR__) . '/app/lib/core.php';
require dirname(__DIR__) . '/app/lib/blocks.php';
require __DIR__ . '/lib.php';

$only = $argv[1] ?? '';   // optional filter: php tests/run.php DefsTest
foreach (glob(__DIR__ . '/*Test.php') as $f) if ($only === '' || str_contains(basename($f), $only)) require $f;

$pass = 0; $fail = 0;
foreach ($GLOBALS['__tests'] as [$name, $fn]) {
    try { $fn(); $pass++; echo "  ok   $name\n"; }
    catch (Throwable $e) { $fail++; echo "  FAIL $name\n       " . get_class($e) . ': ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ")\n"; }
}
echo "\n$pass passed, $fail failed\n";
exit($fail ? 1 : 0);
