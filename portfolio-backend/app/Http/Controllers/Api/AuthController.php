<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        // validate credentials via form request
        $credentials = $request->only('email', 'password');

        // manually check user/password so we can provide a consistent error message
        $user = User::where('email', $credentials['email'])->first();
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // create a personal access token for API usage
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        // revoke current token when using sanctum
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json(['message' => 'Logged out successfully.']);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}


// class AuthController extends Controller
// {
//     public function login(Request $request)
//     {
//         $request->validate([
//             'email'    => 'required|email',
//             'password' => 'required',
//         ]);

//         if (!Auth::attempt($request->only('email', 'password'))) {
//             throw ValidationException::withMessages([
//                 'email' => ['The provided credentials are incorrect.'],
//             ]);
//         }

//         $user  = $request->user();
//         $token = $user->createToken('portfolio-admin')->plainTextToken;

//         return response()->json([
//             'token' => $token,
//             'user'  => [
//                 'id'    => $user->id,
//                 'name'  => $user->name,
//                 'email' => $user->email,
//             ],
//         ]);
//     }

//     public function logout(Request $request)
//     {
//         $request->user()->currentAccessToken()->delete();

//         return response()->json(['message' => 'Logged out successfully.']);
//     }

//     public function me(Request $request)
//     {
//         return response()->json($request->user());
//     }
// }

// Route::post('/login', function (Request $request) {

//     $credentials = $request->validate([
//         'email' => 'required|email',
//         'password' => 'required',
//     ]);

//     if (!Auth::attempt($credentials)) {
//         return response()->json([
//             'message' => 'Invalid login details'
//         ], 401);
//     }

//     $user = Auth::user();
//     $token = $user->createToken('api-token')->plainTextToken;

//     return response()->json([
//         'token' => $token,
//         'user' => $user
//     ]);
// });

