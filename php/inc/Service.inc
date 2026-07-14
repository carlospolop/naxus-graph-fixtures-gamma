<?php require_once __DIR__ . '/Store.inc'; class GammaServiceinc { public function read($key) { return (new GammaStoreinc())->load($key); } }
