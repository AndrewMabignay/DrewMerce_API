<?php

namespace App\Http\Requests\Users;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->id ? decrypt($this->id) : null;

        // 'image', 'mimes:jpeg,png,jpg,jfif',
        return [
            'name' => ['required', 'string', 'max:250'],
            'profile_image' => [$id ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,jpg,jfif', 'max:2048'],
            'bio' => ['nullable', 'string'],
            'gender' => ['required', 'in:male,female,other'],
            'birthday' => ['nullable', 'date'],
            'phone_number' => ['required', 'string', 'max:13'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $id],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:8'], 
            'role' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive,banned'],
        ];
    }

    public function handle(): User
    {
        $isUpdate = $this->filled('id');
        $userId = $isUpdate ? decrypt($this->id) : null;

        $user = $isUpdate ? User::findOrFail($userId) : new User();

        $userProfile = $user->profile_image;

        if ($this->hasFile('profile_image')) {
            if ($userProfile) {
                Storage::disk('public')->delete($userProfile);
            }

            $userProfile = $this->file('profile_image')->store('profile', 'public'); 
        }

        $user->name = $this->name;
        $user->profile_image = $userProfile;
        $user->bio = $this->bio;
        $user->gender = $this->gender;
        $user->birthday = $this->birthday;
        $user->phone_number = $this->phone_number;
        $user->username = $this->username;
        $user->email = $this->email;
        $user->password = $this->password;
        $user->role = $this->role;
        $user->status = $this->status;
        $user->save();

        return $user;
    }
}
