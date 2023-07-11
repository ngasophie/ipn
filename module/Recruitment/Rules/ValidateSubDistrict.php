<?php

namespace Module\Recruitment\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Module\Recruitment\Services\AddressService;

class ValidateSubDistrict implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    protected $districtId;
    protected $attributeName;

    public function __construct($districtId, $attributeName)
    {
        $this->districtId    = $districtId;
        $this->attributeName = $attributeName;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @return bool
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        $addressService = resolve(AddressService::class);
        if (isset($value)) {
            if (empty($this->districtId)) {
                $fail('Giá trị trường ' . $this->attributeName[$attribute] . ' không hợp lệ.');
            } else {
                $subDistrictIds = array_column($addressService->getListSubDistrictByDistrictId($this->districtId), 'id');
                if (!in_array($value, $subDistrictIds)) {
                    $fail('Giá trị ' . $this->attributeName[$attribute] . ' không hợp lệ.');
                }
            }
        }
    }
}
