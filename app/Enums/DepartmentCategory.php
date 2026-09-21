<?php

namespace App\Enums;

enum DepartmentCategory: string
{
    case HRM = 'HRM';
    case CRM = 'CRM';
    case MAN = 'MAN';
    case LOG = 'LOG';
    case ECO = 'ECO';
    case ORD = 'ORD';
    case SCM = 'SCM';
    case WAR = 'WAR';
    case INV = 'INV';
    case PRO = 'PRO';
    case WRF = 'WRF';
    case FIN = 'FIN';
    case PROJ = 'PROJ';
    case IT = 'IT';
    case CEO = 'CEO';

    public function label(): string
    {
        return match ($this) {
            self::HRM => 'Human Resource',
            self::CRM => 'Customer Relationship',
            self::MAN => 'Manufacturing',
            self::LOG => 'Logistics',
            self::ECO => 'E-Commerce',
            self::ORD => 'Order Management',
            self::SCM => 'Supply Chain',
            self::WAR => 'Warehouse',
            self::INV => 'Inventory',
            self::PRO => 'Procurement',
            self::WRF => 'Workforce',
            self::FIN => 'Finance',
            self::PROJ => 'Projects',
            self::IT => 'IT & Systems',
            self::CEO => 'Executive',
        };
    }

    public static function values(): array
    {
        return array_map(
            static fn (self $case): array => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}