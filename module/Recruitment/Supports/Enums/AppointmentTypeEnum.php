<?php

namespace Module\Recruitment\Supports\Enums;

enum AppointmentTypeEnum: string
{
    use EnumToArray;

    case TYPE_EXPECTED_CONTACT   = 'expected_contact';
    case TYPE_EXPECTED_INTERVIEW = 'expected_interview';
    case TYPE_INTERVIEW          = 'interview';
    case TYPE_EXPECTED_JOIN      = 'expected_join';

    public function statusCandidate(): string
    {
        return match ($this) {
            self::TYPE_EXPECTED_CONTACT => CandidateStatus::CONTACT->value,
            self::TYPE_EXPECTED_INTERVIEW, self::TYPE_INTERVIEW => CandidateStatus::INTERVIEW->value,
            self::TYPE_EXPECTED_JOIN => CandidateStatus::EXPECT_JOIN->value,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::TYPE_EXPECTED_CONTACT => 'Cần liên hệ',
            self::TYPE_EXPECTED_INTERVIEW, self::TYPE_INTERVIEW => 'Hẹn phỏng vấn',
            self::TYPE_EXPECTED_JOIN => 'Hẹn nhận việc',
        };
    }

    public static function getByStatusCandidate($statusCandidate): self
    {
        return match ($statusCandidate) {
            CandidateStatus::CONTACT->value     => self::TYPE_EXPECTED_CONTACT,
            CandidateStatus::INTERVIEW->value   => self::TYPE_EXPECTED_INTERVIEW, self::TYPE_INTERVIEW,
            CandidateStatus::EXPECT_JOIN->value => self::TYPE_EXPECTED_JOIN,
        };
    }

    public static function getCanValidateDay(): array
    {
        return [
            self::TYPE_EXPECTED_INTERVIEW->value,
            self::TYPE_INTERVIEW->value,
            self::TYPE_EXPECTED_JOIN->value,
        ];
    }
}
