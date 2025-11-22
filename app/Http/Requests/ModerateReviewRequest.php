<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ModerateReviewRequest extends FormRequest
{
    public function authorize() { return true; }
    public function rules() {
        return [
            'action' => 'required|in:approve,reject,spam'
        ];
    }
}
