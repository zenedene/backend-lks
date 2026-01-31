<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function loginHandler(Request $request){
        $request->validate([
            "id_card_number" => "required",
            "password" => "required"
        ]);

        $user = User::where('id_card_number', $request->id_card_number)->first();

        if(!$user){
            return response()->json([
                "message" => "data user tidak ada",
            ], 422);
        }

        $token = $user->createToken($user->name)->plainTextToken;

        return response()->json([
            "message" => "Berhasil mengambil data",
            "name" => $user->name,
            "born_date" => $user->born_date,
            "gender" => $user->gender,
            "addres" => $user->address,
            "token" => $token,
            "regional" => [
                "regional_id" => $user->regional_id,
                "province" => $user->province,
                "district" => $user->district
            ]

        ], 200);
    }

    public function logoutHandler(Request $request){
        $user = $request->user();
        $user->tokens()->delete();

        return response()->json([
            "message" => "Berhasil menghapus token",
        ], 200);
    }
}
