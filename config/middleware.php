<?php

declare(strict_types=1);

use Slim\App;

return function (App $app): void {

    // process json, form data and xml
    $app->addBodyParsingMiddleware();

    // Resolve the route
    $app->addRoutingMiddleware();

    //capture errors
    $app->addErrorMiddleware(
        false,
        true,
        true
    );
};

?>