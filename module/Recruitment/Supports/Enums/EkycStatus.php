<?php

namespace Module\Recruitment\Supports\Enums;

enum EkycStatus: string
{
    case INITIAL          = 'initial';
    case CONFIRM_PENDING  = 'confirm_pending';
    case CONFIRM_REJECTED = 'confirm_rejected';
    case CONFIRM_MATCHED  = 'confirm_matched';
    case CARD_PENDING     = 'card_pending';
    case REJECTED         = 'rejected';
    case CARD_MATCHED     = 'card_matched';
    case VERIFIED         = 'verified';
}
