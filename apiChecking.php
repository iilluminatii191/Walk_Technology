<?php $return=array(); if (isset($_POST)){ $return['error']=-1; exit(json_encode($return)); }

if (empty($_GET) OR empty(intval($_GET['apiKey'])) OR empty(trim(htmlspecialchars_decode($_GET['apiToken'])))){ $return['error']=0; exit(json_encode($return)); }
if (intval($_GET['apiKey']) <= 0 OR strlen(intval($_GET['apiKey'])) != 5){ $return['error']=1; exit(json_encode($return)); }

require "apiKeys.php";
$key=intval($_GET['apiKey']); $token=trim(htmlspecialchars_decode($_GET['apiToken']));

if (!isset($lemonId[$key])){ $return['error']=2; exit(json_encode($return)); }
if (!isset($lemonPass[$key])){ $return['error']=3; exit(json_encode($return)); }

if (password_verify($token, $lemonPass[$key]) == false){ $return['error']=4; exit(json_encode($return)); }

$extract_get = 0; $extract_post = 0; $extract_order="core";