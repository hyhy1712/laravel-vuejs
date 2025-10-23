<?php

namespace App\Exports;


use App\Repositories\Order\OrderRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\Order\Order;
use Carbon\Carbon;

class OrdersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, ShouldQueue
{
    use Exportable;
    public function __construct(public $params)
    {

    }

    public function query()
    {
        return app(OrderRepository::class)->list(
            $this->params,
            relationShip: [
                'userInfo',
                'campaignInfo',
                'provinceInfo',
                'districtInfo',
                'userCare',
                'package',
                'gift',
                'gift_2',
                'gift_3',
                'group'
            ],
            getBuilder: true
        );
    }

    public function headings(): array
    {
        return [
            __('exports.order.columns.id'),
            __('exports.order.columns.ship_code'),
            __('exports.order.columns.reference_code'),
            __('exports.order.columns.status'),
            __('exports.order.columns.group_id'),
            __('exports.order.columns.business_unit_type'),
            __('exports.order.columns.created_at'),
            __('exports.order.columns.order_date'),
            __('exports.order.columns.success_at'),
            __('exports.order.columns.campaign_name'),
            __('exports.order.columns.customer_name'),
            __('exports.order.columns.phone'),
            __('exports.order.columns.receiver_phone'),
            __('exports.order.columns.province_id'),
            __('exports.order.columns.district_id'),
            __('exports.order.columns.address'),
            __('exports.order.columns.package_id'),
            __('exports.order.columns.item_id'),
            __('exports.order.columns.item_id_2'),
            __('exports.order.columns.item_id_3'),
            __('exports.order.columns.price'),
            __('exports.order.columns.money_received'),
            __('exports.order.columns.user_id'),
            __('exports.order.columns.user_care_id'),
            __('exports.order.columns.payment_method'),
            __('exports.order.columns.fot_id'),
            __('exports.order.columns.delivery_unit'),
            __('exports.order.columns.note'),
            __('exports.order.columns.note_tele'),
            __('exports.order.columns.note_cp')
        ];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->ship_code,
            $order->reference_code,
            getLangValue(__('common.order.status'), $order->status),
            $order->group->name ?? '',
            $order->group?->business_unit_type  !== null ? Order::BU[$order->group->business_unit_type ?? 0] : '',
            $order->created_at->format('d/m/Y H:i') ?? '',
            Carbon::parse($order->order_date)->format('d/m/Y H:i') ?? '',
            Carbon::parse($order->success_at)->format('d/m/Y H:i') ?? '',
            $order->campaign_name ?? '',
            $order->customer_name ?? '',
            $order->phone ?? '',
            $order->receiver_phone ?? '',
            $order->provinceInfo->name ?? '',
            $order->districtInfo->name ?? '',
            $order->address,
            $order->package->name ?? '',
            $order->gift->name ?? '',
            $order->gift_2->name ?? '',
            $order->gift_3->name ?? '',
            $order->price,
            $order->money_received,
            $order->userInfo->username ?? '',
            $order->userCare->username ?? '',
            getLangValue(__('common.order.payment_method'), $order->payment_method),
            getLangValue(__('common.order.order_fot'), $order->fot_id),
            getLangValue(__('common.order.shipping_partners'), $order->delivery_unit),
            $order->note ?? '',
            $order->note_tele ?? '',
            $order->note_cp ?? ''
        ];
    }
}
