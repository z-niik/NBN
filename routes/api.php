<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/admin/check-user-phone/{phone}' , function($phone){

    $user = User::where('phone', $phone)
    ->select('id','first_name','last_name','national_code','username')
    ->first();

    if(!$user){
        return response()->json(['found' => false]);
    }
 dd($user);
    return response()->json([
        'found' => true,
        'user'  => $user,
    ]);
})->name('admin.check-user-phone');
