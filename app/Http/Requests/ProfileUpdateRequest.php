<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s().]{8,20}$/'],
            'date_of_birth' => ['nullable', 'date', 'after:1900-01-01', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'cccd' => ['nullable', 'string', 'regex:/^[0-9]{9,12}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'payment_method_type' => ['nullable', Rule::in(['bank', 'card'])],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_account_number' => ['nullable', 'string', 'max:50', 'regex:/^[0-9A-Za-z\s\-]{4,30}$/'],
            'bank_account_holder' => ['nullable', 'string', 'max:120'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'remove_avatar' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Custom Vietnamese validation messages for profile fields.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'phone.regex' => 'Số điện thoại không hợp lệ (chỉ gồm số và dài từ 8–20 ký tự).',
            'date_of_birth.date' => 'Ngày sinh không hợp lệ.',
            'date_of_birth.before_or_equal' => 'Ngày sinh không được lớn hơn ngày hôm nay.',
            'gender.in' => 'Giới tính được chọn không hợp lệ.',
            'cccd.regex' => 'Số CCCD/CMND phải gồm từ 9 đến 12 chữ số.',
            'address.max' => 'Địa chỉ nhà không được vượt quá 500 ký tự.',
            'payment_method_type.in' => 'Loại thanh toán phải là tài khoản ngân hàng hoặc thẻ.',
            'bank_account_number.regex' => 'Số tài khoản / số thẻ không hợp lệ (4–30 ký tự).',
            'avatar.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'avatar.mimes' => 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, JPEG, PNG, WEBP hoặc GIF.',
            'avatar.max' => 'Dung lượng ảnh đại diện không được vượt quá 5MB.',
        ];
    }
}
