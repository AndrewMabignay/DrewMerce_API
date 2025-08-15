<?php

namespace App\Http\Controllers;

use App\Http\Requests\Users\UserRequest;
use App\Http\Requests\Users\UserRequestIndex;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // USER: DISPLAY | PAGINATION : SEARCH : STATUS : ROLE
    public function index(UserRequestIndex $request) 
    {
        return $request->handle();
    }

    // USER: EDIT FORM
    public function edit($encryptedId) 
    {
        try {
            $id = decrypt($encryptedId);
            $user = User::findOrFail($id);

            return response()->json($user->makeHidden('password'));
        } catch (\Exception $e) {
            return response()->json([ 'error' => 'Invalid ID' ], 400);
        }
    }

    // USER: CREATE & UPDATE 
    public function store(UserRequest $request) 
    {
        return $request->handle();
    }

    // USER: TOGGLE STATUS
    public function toggleStatus($encryptedId) 
    {
        $id = decrypt($encryptedId);
        $user = User::findOrFail($id);

        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        return response()->json([
            'res' => 'Successfully toggle to ' . $user->status
        ]);
    }

    // USER: DELETE
    public function destroy($id) 
    {
        $user = User::findOrFail(decrypt($id));

        // PREVENT DELETING THE ROLE MENTIONED
        if (in_array($user->role, ['Admin'])) {
            return response()->json([
                'message' => $user->role . ' accounts cannot be deleted.'
            ], 403);
        }

        // DELETE PROFILE IMAGE FROM STORAGE
        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            Storage::disk('public')->delete($user->profile_image);
        }

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully.'  
        ], 200);
    }
}
