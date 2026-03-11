<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PostController;
use App\Models\Post;



Route::get('/', function () {
    return view('Home');
});

Route::get('/home', function () {
    return view('Home');
});
Route::get("/contact", function () {
    return view('contact');
});

//parameters
Route::get('/portfolio/{firstname}/{lastname}', function ($firstname, $lastname) {
    return $firstname . " " . $lastname;
});

//Named Routes
Route::get("/test", function () {
    return "this is test";
})->name("testpage");

//Grouped Routes
Route::get('/portfolio', function () {
    return view('portfolio');
});
// Route::get('/portfolio/company', function(){return view('company');});
// Route::get('/portfolio/organization', function(){return view('organization');});

// Route::prefix("portfolio")->Group(function(){
//     Route::get('/company', function(){ return"company";});
//     Route::get('/organization', function(){ return"organization";});
// });

Route::prefix("portfolio")->group(function () {
    Route::get('/company', function () {
        return view('company');
    });
    Route::get('/organization', function () {
        return view('organization');
    });
});


Route::post('/formsubmit', function (Request $request) {

    // $request->validate([
    //     'fullname' => 'required|min:3|max:30',
    //     'email'=>'required|min:3|max:30|email'
    // ]);


    $firstname = $request->input("fullname");
    $email = $request->input("Email");

    return "you have submited $firstname";

})->name("form");


//posts 


Route::resource('posts', PostController::class);
