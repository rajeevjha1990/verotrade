<?php
// Prevent multiple inclusion
if (!defined('CONFIG_LOADED')) {
    define('CONFIG_LOADED', true);
    if ($_SERVER['SERVER_NAME'] == 'localhost') {
        if (!defined('DB_SERVER'))
            define('DB_SERVER', 'localhost');
        if (!defined('DB_USERNAME'))
            define('DB_USERNAME', 'root');
        if (!defined('DB_PASSWORD'))
            define('DB_PASSWORD', '');
        if (!defined('DB_DATABASE'))
            define('DB_DATABASE', 'veron_trade');
        if (!defined('SITE_URL'))
            define('SITE_URL', 'http://localhost/verontrade/');
    } else {
        if (!defined('DB_SERVER'))
            define('DB_SERVER', 'localhost');
        if (!defined('DB_USERNAME'))
            define('DB_USERNAME', 'u313658852_vinvest');
        if (!defined('DB_PASSWORD'))
            define('DB_PASSWORD', '3136@veronInvest');
        if (!defined('DB_DATABASE'))
            define('DB_DATABASE', 'u313658852_vinvest');
        if (!defined('SITE_URL'))
            define('SITE_URL', 'https://veronforex.de/');
    }

    if (!defined('Apps_PATH'))
        define('Apps_PATH', 'apps/');
    if (!defined('Req_FILE'))
        define('Req_FILE', 'common/');
    if (!defined('Req__FILE'))
        define('Req__FILE', 'pages/');
    if (!defined('Req___FILE'))
        define('Req___FILE', 'home/');
    if (!defined('Req____FILE'))
        define('Req____FILE', 'crud/');
    if (!defined('EXT'))
        define('EXT', '.php');
    if (!defined('Req_PATH'))
        define('Req_PATH', 'common/');
    if (!defined('File_PATH'))
        define('File_PATH', 'pages/');

    if (!isset($conn)) {
        $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
        if ($conn->connect_error) {
            die("Database Connection failed: " . $conn->connect_error);
        }
    }
}
/*
<?php
if (!defined('DB_SERVER')) define('DB_SERVER', 'localhost');
if (!defined('DB_SERVER')) define('DB_SERVER', 'localhost');
if (!defined('DB_USERNAME')) define('DB_USERNAME', 'u313658852_vinvest');
if (!defined('DB_PASSWORD')) define('DB_PASSWORD', '3136@veronInvest');
if (!defined('DB_DATABASE')) define('DB_DATABASE', 'u313658852_vinvest');

if (!defined('Apps_PATH')) define('Apps_PATH', 'apps/');
if (!defined('Req_FILE')) define('Req_FILE', 'common/');
if (!defined('Req__FILE')) define('Req__FILE', 'pages/');
if (!defined('Req___FILE')) define('Req___FILE', 'home/');
if (!defined('Req____FILE')) define('Req____FILE', 'crud/');
if (!defined('EXT')) define('EXT','.php');
if (!defined('SITE_URL')) define('SITE_URL','https://veronforex.de/');

## admin settings ##
if (!defined('Req_PATH')) define('Req_PATH', 'common/');
if (!defined('File_PATH')) define('File_PATH', 'pages/');
?>


*/
?>
