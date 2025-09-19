<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function addUser(Request $request) {
       echo $request->username;
       echo "<br/>";
       echo $request->email;
       echo "<br/>";
       print_r($request->skill); //print_r is use for human readable info maily use for array and objects
       echo "<br/>";
       echo $request->gender;
       echo "<br/>";
       echo $request->city;
       echo "<br/>";
    }
}
