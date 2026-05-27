<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case ProcessingStaff = 'processing_staff';
    case QCInspector = 'qc_inspector';
    case Distributor = 'distributor';
    case Manager = 'manager';
}