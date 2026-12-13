<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', 'HomeController@index');
$router->get('/users', 'UsersController@index');
$router->get('/users/{userId:[0-9]+}', 'UsersController@show');

$router->get('/hello-lumen', function () {
    return "<h1>Lumen</h1><p>Hi good developer, thank for using Lumen</p>";
});

$router->get('/hello-lumen/{name}', function ($name) {
    return "<h1>Lumen</h1><p>Hi <b>" . $name ."</b>, thank for using Lumen</p>";
});

$router->get('/scores', ['middleware' => 'login', function () {
    return "<h1>Selamat</h1><p>Nilai anda 100</p>";
}]);

$router->get('authors', 'AuthorsController@index');
$router->get('authors/{id}', 'AuthorsController@show');
$router->post('authors', 'AuthorsController@store');
$router->put('authors/{id}', 'AuthorsController@update');
$router->delete('authors/{id}', 'AuthorsController@destroy');
$router->get('categories', 'CategoriesController@index');
$router->get('categories/{id}', 'CategoriesController@show');
$router->post('categories', 'CategoriesController@store');
$router->put('categories/{id}', 'CategoriesController@update');
$router->delete('categories/{id}', 'CategoriesController@destroy');
$router->get('comments', 'CommentsController@index');
$router->get('comments/{id}', 'CommentsController@show');
$router->post('comments', 'CommentsController@store');
$router->put('comments/{id}', 'CommentsController@update');
$router->delete('comments/{id}', 'CommentsController@destroy');
$router->get('tags', 'TagsController@index');
$router->get('tags/{id}', 'TagsController@show');
$router->post('tags', 'TagsController@store');
$router->put('tags/{id}', 'TagsController@update');
$router->delete('tags/{id}', 'TagsController@destroy');

// authentication
$router->group(['prefix' => 'auth'], function () use ($router) {
    $router->post('/register', 'AuthController@register');
    $router->post('/login', 'AuthController@login');
});

// Post, Book, Comment (harus login)
$router->group(['middleware' => ['auth']], function () use ($router) {
    // Post
    $router->get('/posts', 'PostsController@index');
    $router->get('/posts/status/{status}', 'PostsController@byStatus');
    $router->post('/posts', 'PostsController@store');
    $router->get('/post/{id}', 'PostsController@show');
    $router->put('/post/{id}', 'PostsController@update');
    $router->delete('/post/{id}', 'PostsController@destroy');

    // Book (tantangan)
    $router->get('/books', 'BooksController@index');
    $router->post('/books', 'BooksController@store');
    $router->get('/book/{id}', 'BooksController@show');
    $router->put('/book/{id}', 'BooksController@update');
    $router->delete('/book/{id}', 'BooksController@destroy');

    // Comment per post (tantangan relationship)
    $router->post('/posts/{postId}/comments', 'CommentsController@storeByPost');

     // Profile (upload media)
    $router->post('/profiles', 'ProfilesController@store');
    // Upload image post (tantangan upload media)
    $router->post('/post/{id}/image', 'PostImagesController@store');
});

// public routing (tanpa login)
$router->get('/public/posts', 'PublicController\PostsController@index');
$router->get('/public/post/{id}', 'PublicController\PostsController@show');
$router->get('/public/post/{postId}/comments', 'CommentsController@indexByPost');

// profile routing (public)
$router->get('/profile/{userId}', 'ProfilesController@show');
$router->get('/profile/image/{imageName}', 'ProfilesController@image');

// post image (public)
$router->get('/post/image/{imageName}', 'PostImagesController@show');

