<?php
/*===========================*\
|  Fonction de redirection   |
\*==========================*/

class Redirection {

    public static function target($location = null) {
        if($location) {
            if(is_numeric($location)) {
                switch($location) {
                    case 404:
                        header('HTTP/1.0 404 Not Found');
                        include 'inc/errors/404.php';
                        break;
                }
            }
            header('Location: '. $location);
            exit();
        }
    }

}
