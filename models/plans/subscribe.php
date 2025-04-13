<?php
require '../auth/authFunctions.php';
require 'vendor/autoload.php';

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;

MercadoPagoConfig::setAccessToken('TEST-6643239305109260-033017-3f821df86315c5038cbb0b15cac4ee2d-1079075441');

$preferenceClient = new PreferenceClient();

$preferenceData = [
    "items" => [
        [
            "title" => "Plano Mensal - Barbearia",
            "quantity" => 1,
            "currency_id" => "BRL",
            "unit_price" => 100.00
        ]
    ],
    "back_urls" => [
        "success" => "http://localhost/Time Agend/public/planos.php",
        "failure" => "http://localhost/Time Agend/public/planos.php",
        "pending" => "http://localhost/Time Agend/public/planos.php"
    ],
    "auto_return" => "approved"
];

try {
    $preference = $preferenceClient->create($preferenceData);
    header("Location: " . $preference->init_point);
    exit;
} catch (MPApiException $e) {
    echo "Erro ao criar a preferência de pagamento: " . $e->getMessage();
}
?>
