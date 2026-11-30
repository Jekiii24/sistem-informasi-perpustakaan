<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'member_code' => ['required', 'string', Rule::unique('members', 'member_code')->ignore($this->route('member'))],
            'name' => 'required|string',
            'email' => ['required', 'email', Rule::unique('members', 'email')->ignore($this->route('member'))],
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ];
    }
}
