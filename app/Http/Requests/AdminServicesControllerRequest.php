<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class LoginControllerRequest
 *
 * @package App\Http\Requests\LoginControllerRequest
 * @author  Ashish.Jain
 */
class AdminServicesControllerRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'      => 'required|max:255',
            'address_1' => 'required|max:255',
            'city'      => 'required',
            'state'     => 'required',
            'zip'       => 'required',
            'country'   => 'required',
            'phone'     => 'required',
            'email'     => 'required|email|max:255|unique:users',
            'role'      => 'required|in:user,customer,dealer',
            'boats'     => 'required',
        ];
    }

    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required'      => 'Name is required',
            'address_1.required' => 'Address is required',
            'city.required'      => 'City is required',
            'state.required'     => 'State is required',
            'zip.required'       => 'Zip is required',
            'country.required'   => 'Country is required',
            'phone.required'     => 'Phone is required',
            'email.required'     => 'Email is required!',
            'role.required'      => 'Role is require',
            'boats.required'     => 'Select at least 1 boat',
        ];
    }
}
