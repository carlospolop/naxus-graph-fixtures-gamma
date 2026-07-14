<?php require_once __DIR__ . '/Store.profile'; class GammaServiceprofile { public function read($key) { return (new GammaStoreprofile())->load($key); } }
