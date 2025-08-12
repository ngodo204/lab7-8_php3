<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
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
        $movieId = $this->route('movie');
        return [
            'title' => 'required|unique:movies,title,' . $movieId,
            'poster' => 'required|image|max:2048', // 2MB = 2048KB
            'intro' => 'required',
            'release_date' => 'required|date|after_or_equal:' . date('Y-m-d'),
            'genre_id' => 'required|exists:genres,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được để trống.',
            'title.unique' => 'Tiêu đề đã tồn tại.',
            'poster.required' => 'Áp phích không được để trống.',
            'poster.image' => 'Áp phích phải là file hình ảnh.',
            'poster.max' => 'Áp phích không được vượt quá 2MB.',
            'intro.required' => 'Giới thiệu không được để trống.',
            'release_date.required' => 'Ngày chiếu không được để trống.',
            'release_date.date' => 'Ngày chiếu không hợp lệ.',
            'release_date.after_or_equal' => 'Ngày chiếu phải lớn hơn hoặc bằng ngày hiện tại.',
            'genre_id.required' => 'Thể loại không được để trống.',
            'genre_id.exists' => 'Thể loại không hợp lệ.',
        ];
    }
}
