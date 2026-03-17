<?php
function getDisks(){

    $disks_json= file_get_contents("./disks.json");



    return json_decode($disks_json,true);

}