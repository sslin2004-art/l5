<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

Route::post("/products",[ProductController::class,"CreateProduct"]);

Route::get("/products",[ProductController::class,"getProducts"]);

Route::get("/products/id/{product_id}",[ProductController::class, "getProductById"]);

Route::delete("/products/id/{product_id}",[ProductController::class,"deleteProduct"]);

Route::put("/products",[ProductController::class,"updateProduct"]);






//get
//post
//put
//delete
//status<code>
//100(info)
//200(succcess)
//300(redriect)
//400(client error)
//500(serve error)