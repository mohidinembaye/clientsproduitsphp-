<?php

require(__DIR__ . '/model/clients.model.php');
require(__DIR__ . '/model/products.model.php');
require(__DIR__ . '/model/commandes.model.php');

require(__DIR__ . '/utils/utils.php');

require(__DIR__ . '/service/clients.service.php');
require(__DIR__ . '/service/products.service.php');
require(__DIR__ . '/service/commandes.service.php');

require(__DIR__ . '/controller/clients.controller.php');
require(__DIR__ . '/controller/products.controller.php');
require(__DIR__ . '/controller/commandes.controller.php');

$productsArchived = [];

menuProducts();


