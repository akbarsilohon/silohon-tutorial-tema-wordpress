<?php

define('SILOHON_NAME', 'Silohon');
define('SILOHON_DIR', get_template_directory());
define('SILOHON_URL', get_template_directory_uri());

if(is_admin()){
    require_once 'admin/index.php';
}

require_once 'func/enqueue.php';
require_once 'func/theme.php';
require_once 'func/unregister.php';