<?php
require_once 'src/Database.php';
require_once 'src/Session.php';
require_once 'src/Utils.php';

echo "Username: " . Session::getUsername() . "\n";
echo "Color: " . Session::getUserColor() . "\n";
