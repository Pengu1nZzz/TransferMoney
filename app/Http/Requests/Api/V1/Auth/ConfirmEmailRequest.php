<?php

namespace App\Http\Requests\Api\V1\Auth;

use App\Http\Requests\Api\BaseApiRequest;

class ConfirmEmailRequest extends BaseApiRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
     public function rules(): array
     {
         return [
             'hash' => [
                 'required',
                 'string',
             ],

         ];
     }
     
}