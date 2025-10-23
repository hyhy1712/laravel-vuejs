<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\OrderUpdateRequest;
use App\Http\Requests\Order\OrderCreateRequest;
use App\Services\Order\OrderService;
use Illuminate\Http\Request;
use App\Http\Resources\OrderResource;
use Log;


class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService)
    {
    }

    public function index(Request $request)
    {
        return responder()->success($this->orderService->list($request->all(), relationShip: [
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
        ]));
    }

    public function store(OrderCreateRequest $request)
    {
        $data = $request->all();
        $response = $this->orderService->create($data)->toArray();

        return responseByStatus(status:!empty($data), data: $response);
    }

    public function show($id)
    {
        return responder()->success(
            new OrderResource($this->orderService->detail($id,  [
                'userInfo',
                'campaignInfo',
                'provinceInfo',
                'districtInfo',
                'userCare',
                'package',
                'group'
            ]))
        );
    }

    public function update(OrderUpdateRequest $request, $id)
    {
        $data = $request->all();
        $order = $this->orderService->update($id, $data);
        return responseByStatus($order["status"], $order["message"]);
    }

    public function updateShippingUnit(Request $request)
    {
        $request->validate([
            'delivery_unit' => 'required'
        ]);

        $response = $this->orderService->updates($request->all() ?? []);

        return responseByStatus($response["status"]);
    }

    public function export(Request $request)
    {
        $export = $this->orderService->export($request->only(['filter', 'file_extension']));
        return responder()->success($export);
    }

    public function close(Request $request)
    {
        $this->orderService->closeMultipleOrders($request->ids ?? []);
        return responder()->success();
    }

    public function showPdf($id)
    {
        return responder()->success(
            $this->orderService->showPdf($id,  [
                'provinceInfo'=> fn($query) => $query->select(['id', 'name']),
                'districtInfo'=> fn($query) => $query->select(['id', 'name']),
                'package'=> fn($query) => $query->select(['id', 'name']),
                'gift'=> fn($query) => $query->select(['id', 'name']),
                'gift_2'=> fn($query) => $query->select(['id', 'name']),
                'gift_3'=> fn($query) => $query->select(['id', 'name']),
            ] )
        );
    }

    public function showMultiplePdf(Request $request)
    {
        $ids = $request->ids ?? [];
        if (empty($ids)) {
            return responseByStatus(false, 'No orders selected');
        }
        return responder()->success(
            $this->orderService->showMultiplePdf($ids,  [
                'provinceInfo'=> fn($query) => $query->select(['id', 'name']),
                'districtInfo'=> fn($query) => $query->select(['id', 'name']),
                'package'=> fn($query) => $query->select(['id', 'name']),
                'gift'=> fn($query) => $query->select(['id', 'name']),
                'gift_2'=> fn($query) => $query->select(['id', 'name']),
                'gift_3'=> fn($query) => $query->select(['id', 'name']),
            ] )
        );
    }

    public function generateShipCode($user_id)
    {
        return responder()->success(
            $this->orderService->generateShipCodeByUserId($user_id)
        );
    }
}

