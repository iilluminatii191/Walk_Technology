<?php
$region="sa-santiago-1";
$endpoint="https://XXX.objectstorage.$region.oraclecloud.com"; //Todavía pago $0.01 menusual por los archivos en el object storage de oracle, nica libero esas credenciales xd

// require the AWS SDK for PHP library
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1).'/librerias/aws/aws-autoloader.php';
use Aws\S3\S3Client;

// Establish connection with DreamObjects with an S3 client.
$client = new Aws\S3\S3Client([
    'version'     => 'latest',
    'region'      => $region,
    'endpoint'    => $endpoint,
    'signature_version' => 'v4',
    'use_path_style_endpoint' => true,
    'credentials' => [
	    'key'      => 'XXX',
	    'secret'   => 'XXX',
    ]
]);
//https://help.dreamhost.com/hc/en-us/articles/115002875812 ?>