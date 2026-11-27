<?php
namespace App\Controllers;

use Flight;

class HomeController
{
    /**
     * Startsida.
     */
    public static function index()
    {
        Flight::render('home', [
            'title' => 'Startsida'
        ], 'content');

        Flight::render('layout', ['title' => 'Startsida']);
    }
}
