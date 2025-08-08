<?php


namespace App\classes;


class Product
{
    public  $products = [];
    public function __construct()
    {
        $this->products =
            [
                0=>[
                        'id'=>1,
                        'name'=> 'Cyber Security',
                        'details'=> 'This is cyber security course',
                        'price'=> '40000',
                        'image'=>"assets/img/cyber.png"
                    ],
                1=> [
                        'id'=>2,
                        'name'=> 'Php and Mysql',
                        'details'=> 'This is Php and Mysql course',
                        'price'=> '25000',
                        'image'=>"assets/img/php.png"
                    ],
                2=> [
                        'id'=>3,
                        'name'=> 'Laravel Framework',
                        'details'=> 'This is Laravel Framework course',
                        'price'=> '30000',
                        'image'=>"assets/img/laravel.png"
                    ],
            ];
    }
}