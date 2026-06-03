<?php
require 'vendor/autoload.php';
putenv("DT_CUSTOM_PROP=Application=Consorcio");
include_once (dirname(__DIR__).'\tracking\auth\bootstrap.php');
include_once (dirname(__DIR__).'\tracking\auth\auth.php');
?>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    </head>
    <body>
        <?php include "./navbar/navbar.php"?>
        <div class="flex flex-row min-h-screen justify-center items-center">
        </div>
    </body>
</html>