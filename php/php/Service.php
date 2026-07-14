<?php require_once __DIR__ . '/Store.php'; class GammaServicephp { public function read($key) { return (new GammaStorephp())->load($key); } }
