<?php require_once __DIR__ . '/Store.php4'; class GammaServicephp4 { public function read($key) { return (new GammaStorephp4())->load($key); } }
