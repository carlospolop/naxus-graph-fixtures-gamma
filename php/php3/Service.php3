<?php require_once __DIR__ . '/Store.php3'; class GammaServicephp3 { public function read($key) { return (new GammaStorephp3())->load($key); } }
