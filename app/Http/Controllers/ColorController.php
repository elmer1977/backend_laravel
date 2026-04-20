<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{

 
    /**
     * User registration
     */
    public function register(Request $request){
        $user = new User;
		$user->username = $request->username;
		$user->password = bcrypt($request->password);
		$user->fullname = $request->fullname;
        $user->token = '';
		$user->save();
		return response()->json([
			'msg' => 'User registered.'
		], 200);
    }

    /**
     * User login
     */
    public function login(Request $request){
        $username = $request->username;
        $password = $request->password;
        $user = User::where('username', $username)->first();
        if($user){
            if ($password && Hash::check($password, $user->password)) {
                $token = bin2hex(random_bytes(8));
                $user->token = $token;
                $user->save();
                return response()->json([
                    'msg' => "Login successful",
                    'token' => $token
                ], 200);
            }
            else {
                return response()->json([
                    'msg' => 'Access Denied.'
                ], 400);
            }    
        }
        else {
            return response()->json([
                'msg' => 'Access Denied.'
            ], 400);
        }
    }


    /**
     * User logout
     */
    public function logout(Request $request){
        $tokenh = $request->bearerToken();
        if($tokenh){
            $token = $request->token;
            if($tokenh == $token){
                $user = User::where('token', $token)->first();
                if($user){
                    $user->token = '';
                    $user->save();
                    return response()->json([
                        'msg' => 'Thank you.'
                    ], 200);
                }
                else {
                    return response()->json([
                        'msg' => 'Access Denied'
                    ], 400);
                }
            }
            else{
                return response()->json([
                    'msg' => 'Invalid Token.'
                ], 400);
            }
        }
        else {
            return response()->json([
                'msg' => 'No Token Provided.'
            ], 400);
        }
    }

    /**
     * music create
     */
    public function create(Request $request){
        $token = $request->bearerToken();
        if($token){
            $user = User::where('token', $token)->first();
            if($user){
                $color = new Color;
                $color->title = $request->color;
                $color->artist = $request->color_hexcode;
                $color->save();
                return response()->json([
                    'msg' => 'Color added'
                ], 201);
            }
            else {
                return response()->json([
                    'msg' => 'Invalid Token.'
                ], 400);
            }
        }
        else {
            return response()->json([
                'msg' => 'No Token Provided.'
            ], 400);
        }
    }

     /**
     *Music read
     */
    public function read(Request $request){
        $token = $request->bearerToken();
        if($token){
            $user = User::where('token', $token)->first();
            if($user){
                $color = Color::all();
                return response()->json($color, 200);
            }
            else {
                return response()->json([
                    'msg' => 'Invalid Token.'
                ], 400);
            }
        }
        else {
            return response()->json([
                'msg' => 'No Token Provided.'
            ], 400);
        }
    }
 
     /**
     * Music read by id
     */
    public function read_id(Request $request, $id){
        $token = $request->bearerToken();
        if($token){
            $user = User::where('token', $token)->first();
            if($user){
                $color = Color::find($id);
                if($color){
                    return response()->json($color, 200);
                }
                else {
                    return response()->json([
                        'msg' => 'Color not found.'
                    ], 400);
                }
            }
            else {
                return response()->json([
                    'msg' => 'Invalid Token.'
                ], 400);
            }
        }
        else {
            return response()->json([
                'msg' => 'No Token Provided.'
            ], 400);
        }
    }

  /**
     * Music delete
     */
    public function delete(Request $request){
        $token = $request->bearerToken();
        if($token){
            $user = User::where('token', $token)->first();
            if($user){
                $id = $request->id;
                $color = Color::find($id);
                $color->delete();
                return response()->json([
                    'msg' => 'Color deleted'
                ], 200);
            }
            else {
                return response()->json([
                    'msg' => 'Invalid Token.'
                ], 400);
            }
        }
        else {
            return response()->json([
                'msg' => 'No Token Provided.'
            ], 400);
        }
    }

    /**
     * Music update
     */
    public function update(Request $request){
        $token = $request->bearerToken();
        if($token){
            $user = User::where('token', $token)->first();
            if($user){
                $id_old = $request->id_old;
                $id = $request->id;
                $color1 = $request->color;
                $color_hexcode = $request->color_hexcode;
                $color = Color::find($id_old);
                $color->id = $id;
                $color->color1 = $color;
                $color->color_hexcode = $color_hexcode;
                $color->save();
                return response()->json([
                    'msg' => 'Color updated'
                ], 200);
            }
            else {
                return response()->json([
                    'msg' => 'Invalid Token.'
                ], 400);
            }
        }
        else {
            return response()->json([
                'msg' => 'No Token Provided.'
            ], 400);
        }
    }


   
   

}
