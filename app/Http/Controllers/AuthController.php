<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request) {
        //1. validate the request from user
        try {
            $validated = $request->validate([
            "email" => [
                "required",
                "email",
                "unique:users", // unique:users,email -- unique:table,column pero pwede ding users na lang since matic ng makukuha yung column
            ],
            "first_name" => [
                "required",
                "string",
                "max:30"
            ],
            "last_name" => [
                "required",
                "string",
                "max:30"
            ],
            "middle_name" => [
                "nullable", // middle name optional, can be null.
                "string",
                "max:30"
            ],
            "password" => [
                "required",
                "string",
                "confirmed", // this password should have a matching field, eg in input you should have a password input
                            //and its matching field is password_confirmation.
                "min:6",
            ]
        ]);

        //2. create the user 
        $user = User::create([
             ...$validated, 
            'password' => Hash::make($validated['password']) 
        ]);
        /* shortcut in 
            $user = User::create([
                'email' => $request->email,
            ]);
        */
        //return to dashboard after successfully creating a user 
        return redirect("/login")->with("success","successfully registered");
        // }  catch (ValidationException $e) {
        //     return response()->json([
        //         "errors" => $e->errors(),
        //     ]);

        
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return back()->with("error", $e->getMessage());
        }
        
    }

    public function login (Request $request) {

        try {
            $credentials = $request->validate([
            "email" => [
                "required",
                "email"
            ],
            "password" => [
                "required"
            ]
        ]);

        $user = User::where('email', $credentials['email'])->first(); // first() - gets the first matching result in the query

        if (!$user) {
            return back()
                ->withErrors(['email' => 'The email is not registered']);
        }

        if(!Hash::check( $credentials['password'], $user->password)){
            //if mali
            return back()
            ->withErrors(['password' => 'Password is incorrect'])
            ->onlyInput('email');
        }

   
        return redirect('/dashboard')->with('success','Logged in Successfully');

        if(Auth::attempt($credentials)){
            /*
            regenerates a session ID for the user after successfully loggin in
            a security measure to prevent attack called sessionfixatin 
            */ 
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Successfully logged in'); // redirecting to dashboard
        } 
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());

        }
        

    }
}
