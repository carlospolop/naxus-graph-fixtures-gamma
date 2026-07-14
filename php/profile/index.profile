<?php require_once __DIR__ . '/Service.profile'; function gamma_profile_main() { return (new GammaServiceprofile())->read('health'); }
