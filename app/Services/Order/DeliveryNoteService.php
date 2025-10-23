<?php

namespace App\Services\Order;

use Exception;
use Illuminate\Support\Facades\DB;
use App\Repositories\Order\OrderRepository;
use App\Repositories\Order\DeliveryNoteRepository;
use App\Constants\Shipping as ConstantsOrder;
use App\Constants\DeliveryNoteStatus;
use Log;

class DeliveryNoteService
{
    protected $orderRepository;
    protected $deliveryNoteRepository;
    protected $shippingCarrierDefault = ConstantsOrder::OTHER;
    protected $deliveryNoteStatus = DeliveryNoteStatus::NEW;

    public function __construct(
        OrderRepository        $orderRepository,
        DeliveryNoteRepository $deliveryNoteRepository,
    )
    {
        $this->orderRepository = $orderRepository;
        $this->deliveryNoteRepository = $deliveryNoteRepository;
    }

    public function list(array $params = [])
    {
        return $this->deliveryNoteRepository->list($params, true);
    }

    public function create($data)
    {
        $status = false;
        try {
            $orderId = $data["sale_order_id"];
            $order = $this->orderRepository->getOrderById($orderId);
            $this->generateOrderReceipt($order);
            $status = true;
            $message = __('messages.order.delivery_note.create_success');
        } catch (Exception $e) {
            Log::error('[' . __METHOD__ . '] :' . $e->getMessage() . '-- line: ' . $e->getLine());
            $message = __('messages.order.delivery_note.create_error');
        }
        return ['status' => $status, 'message' => $message];
    }

    public function update($id, array $params)
    {
        $status = false;
        try {
            $this->deliveryNoteRepository->update($params, $id);
            $status = true;
            $message = __('messages.delivery_note.update_success');
        } catch (Exception $e) {
            Log::error('[' . __METHOD__ . '] :' . $e->getMessage());
            $message = __('messages.delivery_note.update_error');
        }
        return ['status' => $status, 'message' => $message];
    }

    private function generateOrderReceipt($data)
    {
        $dataDeliveryNote = [
            'name' => $data->customer_name,
            'phone' => $data->phone,
            'province_id' => $data->province_id,
            'district_id' => $data->district_id,
            'address' => $data->address,
            'status' => $this->deliveryNoteStatus,
            'payment_method' => $data->payment_method,
            'shipping_carrier' => $this->shippingCarrierDefault,
            'notes' => $data->sale_note,
            'order_date' => $data->order_date,
            'delivery_order_code' => $data->order_code,
            'reference_code' => $data->reference_code,
            'user_care_id' => $data->user_care_id,
            'sale_order_id' => $data->id,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ];
        return $this->deliveryNoteRepository->create($dataDeliveryNote);
    }

    public function detail($id)
    {
        $result = $this->deliveryNoteRepository->detail($id);
        return $result;
    }
}
