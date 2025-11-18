<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllUsers()
{
    try {
        $users = User::all(); // Récupérer tous les utilisateurs
        return response()->json([
            'success' => true,
            'data' => $users,
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while fetching users.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    public function login(Request $request)
    {
        $input = $request->only('email', 'password');
        $jwt_token = null;

        if (!$jwt_token = JWTAuth::attempt($input)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Email or Password'
            ], Response::HTTP_UNAUTHORIZED);
        }

        return response()->json([
            'success' => true,
            'token' => $jwt_token,
            'user' => JWTAuth::user(),

        ]);
    }

    /**
     * Register a User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|between:2,100',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|confirmed|min:6',
            'role' => 'required|string|in:admin,client',
            'avatar' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors()->toJson(), 400);
        }

        $user = User::create(array_merge(
            $validator->validated(),
            ['password' => bcrypt($request->password)]
        ));

        return response()->json([
            'message' => 'User successfully registered.',
            'user' => $user
        ], 201);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */

    public function logout()
    {
        $this->guard()->logout();
        return response()->json([
            'status' => 'success',
            'msg' => 'Logged out Successfully.'
        ], 200);
    }

    /**
     * Return auth guard
     */
    private function guard()
    {
        return auth('api');
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->createNewToken(auth('api')->refresh());
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function userProfile()
    {
        return response()->json(auth('api')->user());
    }

    /**
     * Get the token array structure.
     *
     * @param string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createNewToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => auth('api')->user()
        ]);
    }
     // Ajouter un nouveau client
     public function addClient(Request $request)
     {
         $validator = Validator::make($request->all(), [
             'name' => 'required|string|between:2,100',
             'email' => 'required|string|email|max:100|unique:users',
             'password' => 'required|string|min:6',
             'role' => 'required|string|in:client',
             'avatar' => 'nullable|string',
         ]);

         if ($validator->fails()) {
             return response()->json($validator->errors(), 400);
         }

         $client = User::create(array_merge($validator->validated(), ['password' => bcrypt($request->password)]));

         return response()->json(['message' => 'Client added successfully.', 'client' => $client], 201);
     }

     // Modifier un client existant
     public function updateClient(Request $request, $id)
     {
         $client = User::find($id);

         if (!$client) {
             return response()->json(['message' => 'Client not found'], 404);
         }

         $validator = Validator::make($request->all(), [
             'name' => 'string|between:2,100',
             'email' => 'string|email|max:100|unique:users,email,' . $id,
             'password' => 'string|min:6',
             'avatar' => 'nullable|string',
         ]);

         if ($validator->fails()) {
             return response()->json($validator->errors(), 400);
         }

         $client->update($validator->validated());

         return response()->json(['message' => 'Client updated successfully.', 'client' => $client], 200);
     }

     // Supprimer un client
     public function deleteClient($id)
     {
         $client = User::find($id);

         if (!$client) {
             return response()->json(['message' => 'Client not found'], 404);
         }

         $client->delete();

         return response()->json(['message' => 'Client deleted successfully.'], 200);
     }
     public function show($id) {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }
        return response()->json($user);
    }

    public function getAuthenticatedUser()
{
    try {
        $user = JWTAuth::user();  // Récupérer l'utilisateur authentifié
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found or not authenticated'
            ], 401);
        }

        // Retourner le nom et l'ID de l'utilisateur
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
            ]
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while fetching the user.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

public function clientsPaginate()
{
    try {
        // Nombre d'éléments par page, avec une valeur par défaut de 4
        $perPage = request()->input('pageSize', 4); 
        
        // Filtrer les utilisateurs ayant le rôle 'client' et paginer
        $clients = User::where('role', 'client')->paginate($perPage);

        // Retourner le résultat paginé
        return response()->json([
            'clients' => $clients->items(), // Les clients paginés
            'totalPages' => $clients->lastPage(), // Nombre total de pages
            'currentPage' => $clients->currentPage(), // Page actuelle
            'totalItems' => $clients->total(), // Nombre total de clients
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => "An error occurred while paginating clients: {$e->getMessage()}",
        ], 500);
    }
}


}
