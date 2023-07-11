<?php

namespace Module\Recruitment\Http\Requests;

use App\Rules\AgeBetween;
use App\Rules\PhoneNumber;
use App\Rules\StringOrFile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\Recruitment\Supports\Enums\Relationship;

class UploadDocumentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'curriculum_vitae'       => 'array',
            'curriculum_vitae.*'     => [new StringOrFile(), 'required_with:curriculum_vitae', 'distinct'],

            'id_card'                => 'array',
            'id_card.front'          => 'string|required_with:id_card',
            'id_card.backside'       => 'string|required_with:id_card',

            'cic_credit_info'          => 'array',
            'cic_credit_info.file_pdf' => [new StringOrFile(), 'required_with:cic_credit_info'],
            'cic_credit_info.video'    => [new StringOrFile(), 'required_with:cic_credit_info', 'different:cic_credit_info.file_pdf'],

            'guarantee_commitment'                     => [
                'array',
                'required_with:guardian_name,guardian_birthday,guardian_id_card,guardian_issue_date,guardian_place_grant,' .
                'guardian_resident_address_province,guardian_resident_address_district,guardian_resident_address_sub_district,' .
                'guardian_current_address_detail,guardian_relation,guardian_phone,guardian_authentic_place',
            ],
            'guarantee_commitment.*'                   => ['required_with:guarantee_commitment', new StringOrFile(), 'distinct'],
            'guardian_name'                            => 'string|required_with:guarantee_commitment',
            'guardian_birthday'                        => [
                'required_with:guarantee_commitment',
                'date_format:Y-m-d',
                new AgeBetween(18, 65),
            ],
            'guardian_id_card'                         => ['required_with:guarantee_commitment', 'regex:/^(\d{9}|\d{12})$/'],
            'guardian_issue_date'                      => 'date_format:Y-m-d|required_with:guarantee_commitment',
            'guardian_place_grant'                     => 'integer|required_with:guarantee_commitment',
            'guardian_resident_address_province'       => 'integer|required_with:guarantee_commitment',
            'guardian_resident_address_district'       => 'integer|required_with:guarantee_commitment',
            'guardian_resident_address_sub_district'   => 'integer|required_with:guarantee_commitment',
            'guardian_current_address_province'        => 'integer|required_with:guarantee_commitment',
            'guardian_current_address_district'        => 'integer|required_with:guarantee_commitment',
            'guardian_current_address_sub_district'    => 'integer|required_with:guarantee_commitment',
            'guardian_current_address_detail'          => 'string|required_with:guarantee_commitment',
            'guardian_relation'                        => [
                'string', 'required_with:guarantee_commitment',
                Rule::enum(Relationship::class),
            ],
            'guardian_phone'                           => [
                'required_with:guarantee_commitment',
                new PhoneNumber(),
            ],
            'guardian_authentic_place'                 => 'string|required_with:guarantee_commitment',

            'driver_license'   => ['array'],
            'driver_license.*' => ['required_with:driver_license', new StringOrFile(), 'distinct'],

            'vehicle_registration_certificate'   => ['array', 'required_with:head_license_plate,tail_license_plate'],
            'vehicle_registration_certificate.*' => ['required_with:vehicle_registration_certificate', new StringOrFile()],
            'head_license_plate'                 => ['required_with:vehicle_registration_certificate', 'string', 'max:6', 'regex:/^(?=.*[0-9])(?=.*[a-zA-ZĐ])([a-zA-Z0-9-.Đ]+)$/'],
            'tail_license_plate'                 => ['required_with:vehicle_registration_certificate', 'string', 'max:7', 'regex:/^[0-9.-]+$/'],

            'criminal_record_appointment'      => 'array',
            'criminal_record_appointment.*'    => ['required_with:criminal_record_appointment', new StringOrFile(), 'distinct'],

            'degree'   => 'array',
            'degree.*' => ['required_with:degree', new StringOrFile(), 'distinct'],
        ];
    }

    public function messages()
    {
        return [
            'guardian_birthday.',
        ];
    }

    public function attributes()
    {
        return [
            'curriculum_vitae'       => __('attributes.user_document.curriculum_vitae'),
            'curriculum_vitae.*'     => __('attributes.user_document.curriculum_vitae'),
            'id_card'                => __('attributes.user_document.id_card'),
            'id_card.front'          => __('attributes.user_document.id_card'),
            'id_card.backside'       => __('attributes.user_document.id_card'),
            'health_certification'   => __('attributes.user_document.health_certification'),
            'health_certification.*' => __('attributes.user_document.health_certification'),

            'cic_credit_info'               => __('attributes.user_document.cic_credit_info'),
            'cic_credit_info.file_pdf'      => __('attributes.user_document.cic_credit_info_pdf'),
            'cic_credit_info.video'         => __('attributes.user_document.cic_credit_info_video'),

            'guarantee_commitment'                   => __('attributes.user_document.guarantee_commitment'),
            'guarantee_commitment.*'                 => __('attributes.user_document.guarantee_commitment'),
            'guardian_name'                          => __('attributes.user_document.guardian_name'),
            'guardian_birthday'                      => __('attributes.user_document.guardian_birthday'),
            'guardian_id_card'                       => __('attributes.user_document.guardian_id_card'),
            'guardian_issue_date'                    => __('attributes.user_document.guardian_issue_date'),
            'guardian_place_grant'                   => __('attributes.user_document.guardian_place_grant'),
            'guardian_resident_address_province'     => __('attributes.user_document.guardian_resident_address_province'),
            'guardian_resident_address_district'     => __('attributes.user_document.guardian_resident_address_district'),
            'guardian_resident_address_sub_district' => __('attributes.user_document.guardian_resident_address_sub_district'),
            'guardian_current_address_province'      => __('attributes.user_document.guardian_current_address_province'),
            'guardian_current_address_district'      => __('attributes.user_document.guardian_current_address_district'),
            'guardian_current_address_sub_district'  => __('attributes.user_document.guardian_current_address_sub_district'),
            'guardian_current_address_detail'        => __('attributes.user_document.guardian_current_address_detail'),
            'guardian_relation'                      => __('attributes.user_document.guardian_relation'),
            'guardian_phone'                         => __('attributes.user_document.guardian_phone'),
            'guardian_authentic_place'               => __('attributes.user_document.guardian_authentic_place'),

            'driver_license'   => __('attributes.user_document.driver_license'),
            'driver_license.*' => __('attributes.user_document.driver_license'),

            'vehicle_registration_certificate'        => __('attributes.user_document.vehicle_registration_certificate'),
            'vehicle_registration_certificate.*'      => __('attributes.user_document.vehicle_registration_certificate'),
            'head_license_plate'                      => __('attributes.user_document.head_license_plate'),
            'tail_license_plate'                      => __('attributes.user_document.tail_license_plate'),

            'criminal_record_appointment'   => __('attributes.user_document.criminal_record_appointment'),
            'criminal_record_appointment.*' => __('attributes.user_document.criminal_record_appointment'),

            'degree'   => __('attributes.user_document.degree'),
            'degree.*' => __('attributes.user_document.degree'),
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
