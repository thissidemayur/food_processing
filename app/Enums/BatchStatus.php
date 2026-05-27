<?php

namespace App\Enums;

enum BatchStatus: string
{
    case Registered = 'registered';
    case InProcessing = 'in_processing';
    case QCPending = 'qc_pending';
    case QCApproved = 'qc_approved';
    case QCRejected = 'qc_rejected';
    case InStorage = 'in_storage';
    case Dispatched = 'dispatched';
    case Delivered = 'delivered';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Registered',
            self::InProcessing => 'In Processing',
            self::QCPending => 'QC Pending',
            self::QCApproved => 'QC Approved',
            self::QCRejected => 'QC Rejected',
            self::InStorage => 'In Storage',
            self::Dispatched => 'Dispatched',
            self::Delivered => 'Delivered',
        };
    }

    public function canTransitionTo(BatchStatus $next): bool
    {
        return in_array($next, $this->allowedTransitions());
    }

    private function allowedTransitions(): array
    {
        return match ($this) {
            self::Registered => [self::InProcessing],
            self::InProcessing => [self::QCPending],
            self::QCPending => [self::QCApproved, self::QCRejected],
            self::QCApproved => [self::InStorage],
            self::InStorage => [self::Dispatched],
            self::Dispatched => [self::Delivered],
            default => [],
        };
    }
}