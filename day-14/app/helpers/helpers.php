<?php

function test ()
{
    echo  "Hello ME";
}

function view ($page, $data = [], $print = true)
{
    $output = "view not found";
    $filepath = "views/".$page.'.php';

    if (file_exists($filepath))
    {
        ob_start();
        extract($data);
        include $filepath;
        $output = ob_get_clean();
    }
    if ($print)
    {
        print $output;
    }
}