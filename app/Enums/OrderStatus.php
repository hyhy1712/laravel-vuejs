<?php

namespace App\Enums;

enum OrderStatus: int
{
    case NOT_TRANSFERRED = 0;
    case DELIVERED = 1;
    case OUT_FOR_DELIVERY = 2;
    case RETURNED = 4;
    case REDELIVER = 5;
    case CANCELLED = 7;
    case CLOSED = 8;
    case RETURN_REQUESTED = 9;
    case EXPIRED_PROCESSING = 10;
    case PENDING_SALES = 11;
    case RECEIVED = 12;
    case CANCELLED_BY_SALE = 13;
    case IN_TRANSIT = 14;
    case DELIVERING_BY_DHL = 101;

    public function label(): string
    {
        return match ($this) {
            self::NOT_TRANSFERRED => 'Chưa chuyển đơn',
            self::DELIVERED => 'Giao thành công',
            self::OUT_FOR_DELIVERY => 'Đang giao',
            self::RETURNED => 'Đã hoàn',
            self::REDELIVER => 'Giao lại',
            self::CANCELLED => 'Đã hủy',
            self::CLOSED => 'Đóng đơn',
            self::RETURN_REQUESTED => 'Báo hoàn',
            self::EXPIRED_PROCESSING => 'Quá hạn xử lý',
            self::PENDING_SALES => 'Chờ sales xử lý',
            self::RECEIVED => 'Tiếp nhận',
            self::CANCELLED_BY_SALE => 'Sale báo huỷ',
            self::IN_TRANSIT => 'Đang vận chuyển',
            self::DELIVERING_BY_DHL => 'Giao hàng DHL'
        };
    }

    public static function finalStatuses(): array
    {
        return [
            self::DELIVERED,
            self::RETURNED,
            self::CANCELLED,
        ];
    }

    public function isFinalStatus(): bool
    {
        return in_array($this, self::finalStatuses(), strict: true);
    }
}
