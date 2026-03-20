<?php
require 'inc/backend.inc.php';
session_destroy();
Redirection::target($url_site);
