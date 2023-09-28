<?php
//main index file
require_once('inc/db.php');
require_once('inc/functions.php');

if (!CheckSession()) {
    include_once('pages/login.php');
} else {
    include_once('pages/main.php');
}
