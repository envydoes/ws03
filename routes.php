<?php
        // return [
        //     '/' => 'controllers/home.php',
        //     '/listings' => 'controllers/listings/index.php',
        //     '/listings/create' => 'controllers/listings/create.php',
        //     '404' => 'controllers/error/404.php'
        // ];

        $router->get('/', 'HomeController@index');
        $router->get('/listings', 'ListingController@index');
        $router->get('/listings/search', 'ListingController@search');
        $router->get('/listings/create', 'ListingController@create', ['auth']);
        $router->get('/listing/{id}', 'ListingController@show');
        $router->get('/listing/{id}/edit', 'ListingController@edit', ['auth']);

        // Listings POST/PUT/DELETE routes (CRUD)
        $router->post('/listings/store', 'ListingController@store', ['auth']);
        $router->put('/listing/{id}', 'ListingController@update', ['auth']);
        $router->delete('/listing/{id}', 'ListingController@destroy', ['auth']);

        // Authentication routes
        $router->get('/register', 'UserController@showCreate', ['guest']);
        $router->post('/register', 'UserController@store');
        $router->get('/login', 'UserController@showLogin', ['guest']);
        $router->post('/login', 'UserController@login');
        $router->post('/logout', 'UserController@logout');

?>