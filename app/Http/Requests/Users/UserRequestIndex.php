<?php

namespace App\Http\Requests\Users;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRequestIndex extends FormRequest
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
        return [
            //
        ];
    }

    public function handle(): LengthAwarePaginator
    {
        $perPage = $this->get('per_page', 5); // DEFAULT 5 PAGE
        $search  = $this->get('search', null);
        $status  = $this->get('status', null); 

        $query = User::query();

        // SEARCH FILTER
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('gender', 'like', "%{$search}%")
                ->orWhere('birthday', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%")
                ->orWhere('username', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // STATUS FILTER
        if ($status && in_array($status, ['active', 'inactive', 'banned'])) {
            $query->where('status', $status);
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->through(function ($user) {
                $user->encrypted_id = encrypt($user->id);
                $user->created_date = $user->created_at->format('Y-m-d');
                return $user;
            });

        return $users;
    }
}
