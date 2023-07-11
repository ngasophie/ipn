<?php

namespace Module\Recruitment\Supports\Enums;

enum DocumentKey: string
{
    case CURRICULUM_VITAE                 = 'curriculum_vitae';
    case ID_CARD                          = 'id_card';
    case CIC_CREDIT_INFO                  = 'cic_credit_info';
    case GUARANTEE_COMMITMENT             = 'guarantee_commitment';
    case DRIVER_LICENSE                   = 'driver_license';
    case VEHICLE_REGISTRATION_CERTIFICATE = 'vehicle_registration_certificate';
    case CRIMINAL_RECORD_APPOINTMENT      = 'criminal_record_appointment';
    case DEGREE                           = 'degree';

    public function documentId(): int
    {
        return match ($this) {
            self::CURRICULUM_VITAE                 => 1,
            self::ID_CARD                          => 2,
            self::CIC_CREDIT_INFO                  => 58,
            self::GUARANTEE_COMMITMENT             => 10,
            self::DRIVER_LICENSE                   => 46,
            self::VEHICLE_REGISTRATION_CERTIFICATE => 60,
            self::CRIMINAL_RECORD_APPOINTMENT      => 57,
            self::DEGREE                           => 6,
        };
    }
}
