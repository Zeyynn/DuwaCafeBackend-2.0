<?php

namespace Modules\Menu\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Modules\Menu\Providers\Enums\MenuStatus;

class CreateMenuRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'menu_name' => 'required|string|max:255',
            'menu_type' => 'required|string|exists:menu_categories,slug',
            'menu_slug' => 'required|string|max:255|unique:menu_items,slug',
            'menu_description' => 'nullable|string',
            'menu_price_cents' => 'required|integer|min:0',
            'menu_status' => ['required', 'string', new Enum(MenuStatus::class)],
            'image' => 'nullable|file|image|max:5120',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('menu_status')) {
            $this->merge(['menu_status' => strtolower($this->menu_status)]);
        }
    }
}
