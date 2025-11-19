<?php

use Twig\Loader\FilesystemLoader;

use EsperoSoft\Faker\Faker;

require_once dirname(__DIR__). '/vendor/autoload.php';

$loader = new FilesystemLoader(dirname(__DIR__).'/templates');

$twig = new \Twig\Environment($loader, [
    // 'cache' =>(__DIR__). '/var/cache',
]);

$faker = new Faker();

$users = [];

for ($i=0; $i < 50 ; $i++) { 
    $users[$i] = $faker -> full_name();
}

echo $twig->render('index.html.twig',[
    "title" => "Page Accueil",
    "users" => $users
]);







