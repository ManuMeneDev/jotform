<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require __DIR__."/vendor/autoload.php";
 use JotForm;   //class namespace
 $config = require __DIR__."/config.php";
 $myapikey= $config["apikey"];
    $jotformAPI = new JotForm($myapikey);
    $forms = $jotformAPI->getForms();
    
    foreach ($forms as $form) {
        print $form["title"];
            //Get Form Info
        $forminfo = $jotformAPI->getForm($form["id"]);
        echo "<pre>";
        print_r($forminfo);
        echo "</pre>";
    }

