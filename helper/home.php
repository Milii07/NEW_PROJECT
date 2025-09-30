<?php


function getCarFiles() {
    $carDir = $_SERVER['DOCUMENT_ROOT'].'/new_project/uploads/cars';
    $carFiles = glob($carDir . "/*.{jpg,png,jpeg,webp}", GLOB_BRACE);

    // Hiq file-t e fshehur dhe duplikatet
    $carFiles = array_filter($carFiles, function($file){
        return basename($file)[0] !== '.';
    });

    return array_unique($carFiles);
}
