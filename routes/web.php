<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/create-product',function(){
    return "create product page";
})->middleware('permission:create_product');

Route::get('/edit-product',function(){
    return "edit product page";
})->middleware('permission:edit_product');

Route::get('/delete-product',function(){
    return 'delete product page';
})->middleware('permission:delete_product');
