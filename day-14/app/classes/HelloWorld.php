<?php

namespace App\classes;
use App\classes\Product;
class HelloWorld
{
    public $message, $students = [], $courses = [], $data = [], $i, $instituteName, $firstNumber, $secondNumber, $thirdNumber; // property decleare

    public function __construct()
    {
        $this->message      = true; // property use, string, integer, double, boolean
        $this->firstNumber  = 10; //
        $this->secondNumber = 20;  //
        $this->thirdNumber  = 30;  //
    }
    public function index()
    {
        $product = new Product();
       $products = $product->products;
        return view('home',['products' => $products ]);

    }

    public function demo()
    {
        echo $this->instituteName;
    }
}