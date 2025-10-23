<?php

namespace App\Http\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Services\Campaign\CampaignAttributeService;
use Illuminate\Http\Request;

class CampaignAttributeController extends Controller
{

    public function __construct( public CampaignAttributeService $campaignAttributeService)
    {
    }

    public function options(Request $request)
    {
        return responder()->success($this->campaignAttributeService->list($request->all(), columns: ['id', 'name', 'value'], paginate: false));
    }

    public function index(Request $request)
    {
        return responder()->success($this->campaignAttributeService->list($request->all()));
    }

    public function activate($id)
    {
        $this->campaignAttributeService->activate($id);
        return responder()->success();
    }

    public function deactivate($id)
    {
        $this->campaignAttributeService->deactivate($id);
        return responder()->success();
    }
}
