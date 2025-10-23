<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\CreateDeliveryNoteRequest;
use App\Http\Requests\Order\UpdateDeliveryNoteRequest;
use App\Services\Order\DeliveryNoteService;
use Illuminate\Http\Request;
use Log;

class DeliveryNoteController extends Controller
{

    public function __construct(DeliveryNoteService $deliveryNoteService)
    {
        $this->deliveryNoteService = $deliveryNoteService;
    }

    public function  index(Request $request){
        return responder()->success($this->deliveryNoteService->list($request->all()));
    }

    public function store(CreateDeliveryNoteRequest $request)
    {
        $data = $request->all();
        $deliveryNote = $this->deliveryNoteService->create($data);
        return responseByStatus($deliveryNote["status"], $deliveryNote["message"]);
    }

    public function update(UpdateDeliveryNoteRequest $request, $id)
    {
        $data = $request->all();
        $deliveryNote = $this->deliveryNoteService->update($id, $data);
        return responseByStatus($deliveryNote["status"], $deliveryNote["message"]);
    }

    public function show($id)
    {
        return responder()->success($this->deliveryNoteService->detail($id));
    }

}

