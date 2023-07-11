<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\UserProfile;
use Module\Recruitment\Rules\ValidateChannel;
use Module\Recruitment\Rules\ValidateSubDistrict;
use Module\Recruitment\Rules\ValidateWorkShift;
use Module\Recruitment\Rules\ValidateWorkType;
use Module\Recruitment\Services\AddressService;

class AddOrUpdateCandidateInfoRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $addressService = resolve(AddressService::class);

        return [
            'name'                                            => 'required|string|max:100',
            'phone'                                           => ['required', 'regex:/(84|0[3|5|7|8|9])+([0-9]{8})\b/'],
            'card_id'                                         => ['numeric', 'regex:/^\d{9}(?:\d{3})?$/'],
            'place_issue_card_id'                             => Rule::in(array_column($addressService->getListPoiIdentityCard(), 'id')),
            'date_issue_card_id'                              => 'date|date_format:Y-m-d|before:today',
            'birthday'                                        => 'date|date_format:Y-m-d|before:today',
            'gender'                                          => Rule::in(UserProfile::STATUS_GENDER),
            'email'                                           => 'email:rfc,dns',
            'resident_address_province'                       => Rule::in(array_column($addressService->getListProvince(), 'id')),
            'resident_address_district'                       => Rule::in(array_column($addressService->getListDistrictByProvinceId([$this->request->get('resident_address_province')]), 'id')),
            'resident_address_sub_district'                   => new ValidateSubDistrict($this->request->get('resident_address_district'), $this->attributes()),
            'resident_address_detail'                         => 'string|max:255',
            'current_address_province'                        => 'required|' .Rule::in(array_column($addressService->getListProvince(), 'id')),
            'current_address_district'                        => 'required|'. Rule::in(array_column($addressService->getListDistrictByProvinceId([$this->request->get('current_address_province')]), 'id')),
            'current_address_sub_district'                    => ['required', new ValidateSubDistrict($this->request->get('current_address_district'), $this->attributes())],
            'current_address_detail'                          => 'string|max:255',
            'source'                                          => 'required|'.Rule::in(Candidate::STATUS_SOURCE_RECRUITMENT),
            'channel'                                         => ['required', new ValidateChannel($this->request->get('source'))],
            'apply_date'                                      => 'date|date_format:Y-m-d|before:today',
            'device_android'                                  => Rule::in([0, 1]),
            'job_id'                                          => 'required',
            'work_type'                                       => new ValidateWorkType($this->request->get('job_id')),
            'work_shift'                                      => new ValidateWorkShift($this->request->get('work_type')),
            'province_register_id'                            => 'required|'.Rule::in(array_column($addressService->getListProvince(), 'id')),
            'district_register_id'                            => Rule::in(array_column($addressService->getListDistrictByProvinceId([$this->request->get('province_register_id')]), 'id')),
            'expected_join_time'                              => Rule::in(Candidate::STATUS_EXPECT_JOIN_TIME),
            'have_experience'                                 => Rule::in([0, 1]),
            'year_experience'                                 => 'integer|min:0|max:99',
            'income_last_six_month'                           => 'array',
            'income_last_six_month.*'                         => 'numeric|min:0',
            'company'                                         => 'array',
            'company.*.name'                                  => 'string:max:255',
            'company.*.experience_year'                       => 'integer|min:0',
            'reason_leave'                                    => 'array',
            'reason_leave.*'                                  => Rule::in(Candidate::STATUS_REASON_LEAVE),
            'reasons_choosing_ghtk'                           => 'array',
            'reasons_choosing_ghtk.*'                         => Rule::in(Candidate::STATUS_REASON_CHOOSING_GHTK),
            'desired_salary'                                  => 'array',
            'desired_salary.*'                                => 'numeric|min:0',
            'stick_with_ghtk'                                 => Rule::in(Candidate::STATUS_STICK_WITH_GHTK),
            'work_overtime'                                   => Rule::in([0, 1]),
            'question'                                        => 'string:max:255',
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

    public function attributes(): array
    {
        return [
            'name'                                            => 'tên ứng viên',
            'card_id'                                         => 'số CMND/CCCD',
            'place_issue_card_id'                             => 'nơi cấp CMND/CCCD',
            'date_issue_card_id'                              => 'ngày cấp CMND/CCCD',
            'birthday'                                        => 'ngày sinh ứng viên',
            'gender'                                          => 'giới tính',
            'phone'                                           => 'số điện thoại',
            'email'                                           => 'địa chỉ email',
            'resident_address_province'                       => 'địa chỉ thường trú Tỉnh/TP',
            'resident_address_district'                       => 'địa chỉ thường trú Quận/Huyện',
            'resident_address_sub_district'                   => 'địa chỉ thường trú Phường/Xã',
            'resident_address_detail'                         => 'địa chỉ thường trú chi tiết',
            'current_address_province'                        => 'địa chỉ hiện tại Tỉnh/TP',
            'current_address_district'                        => 'địa chỉ hiện tại Quận/Huyện',
            'current_address_sub_district'                    => 'địa chỉ hiện tại Phường/Xã',
            'current_address_detail'                          => 'địa chỉ hiện tại chi tiết',
            'source'                                          => 'nguồn tuyển dụng',
            'channel'                                         => 'kênh tuyển dụng',
            'apply_date'                                      => 'ngày ứng tuyển',
            'device_android'                                  => 'smart phone HĐH Android',
            'job_id'                                          => 'id của công việc',
            'work_type'                                       => 'hình thức làm việc',
            'work_shift'                                      => 'ca làm việc',
            'province_register_id'                            => 'tỉnh làm việc',
            'district_register_id'                            => 'huyện làm việc',
            'expected_join_time'                              => 'dự kiến nhận việc',
            'have_experience'                                 => 'kinh nghiệm làm việc',
            'year_experience'                                 => 'số năm kinh nghiệm',
            'income_last_six_month'                           => 'mức thu nhập 6 tháng gần nhất',
            'company'                                         => 'công ty',
            'company.*.name'                                  => 'tên công ty',
            'company.*.experience_year'                       => 'số năm kinh nghiệm làm việc tại công ty',
            'reason_leave'                                    => 'lý do nghỉ ở công ty cũ',
            'reasons_choosing_ghtk'                           => 'lý do chọn làm việc ở Giao hàng tiết kiệm',
            'desired_salary'                                  => 'mức lương mong muốn',
            'stick_with_ghtk'                                 => 'thời gian gắn bó',
            'work_overtime'                                   => 'làm việc ngoài giờ',
            'question'                                        => 'câu hỏi dành cho Giao Hàng Tiết Kiệm',
        ];
    }

    public function messages()
    {
        return [
            'card_id.regex'               => 'Trường :attribute phải có độ dài là 9 hoặc 12.',
            'date_issue_card_id.before'   => 'Trường :attribute phải là một ngày trước ngày hiện tại.',
            'birthday.before'             => 'Trường :attribute phải là một ngày trước ngày hiện tại.',
            'apply_date.before'           => 'Trường :attribute phải là một ngày trước ngày hiện tại.',
        ];
    }
}
