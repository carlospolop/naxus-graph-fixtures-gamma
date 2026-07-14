<?php require_once __DIR__ . '/Store.php5'; class GammaServicephp5 { public function read($key) { return (new GammaStorephp5())->load($key); } }
