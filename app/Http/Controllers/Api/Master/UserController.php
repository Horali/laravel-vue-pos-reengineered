<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\UserRequest;
use App\Models\User;
use App\Support\ImageUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private const FOLDER = 'users';

    public function index(Request $request)
    {
        $search = (string) $request->query('search', '');

        return User::where(fn ($query) => $query
            ->where('name', 'like', "%{$search}%")
            ->orWhere('username', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(10);
    }

    public function store(UserRequest $request): JsonResponse
    {
        $data = $request->safe()->except('photo');
        $data['image_name'] = $request->hasFile('photo') ? ImageUpload::store($request->file('photo'), self::FOLDER) : null;

        // The "hashed" cast on the model hashes the password.
        return response()->json(User::create($data), 201);
    }

    public function show(User $user): User
    {
        return $user;
    }

    public function update(UserRequest $request, User $user): User
    {
        $data = $request->safe()->except(['photo', 'password']);
        $data['image_name'] = ImageUpload::replace($request->file('photo'), self::FOLDER, $user->image_name);

        // Keep the old password when the form leaves it empty.
        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }

        $user->update($data);

        return $user;
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->is($request->user())) {
            return response()->json(['message' => 'Anda tidak bisa menghapus akun sendiri.'], 422);
        }

        // Orders keep their cashier (orders.user_id is a foreign key), so a user with orders stays.
        if ($user->orders()->exists()) {
            return response()->json(['message' => 'Pengguna sudah memiliki transaksi, jadi tidak bisa dihapus.'], 422);
        }

        // The file goes first, while this row still counts as one of its users (see ImageUpload::delete).
        ImageUpload::delete(self::FOLDER, $user->image_name);
        $user->delete();

        return response()->json(['message' => 'Pengguna dihapus.']);
    }
}
