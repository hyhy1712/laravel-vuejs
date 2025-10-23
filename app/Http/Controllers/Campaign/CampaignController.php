<?php

namespace App\Http\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Services\Campaign\CampaignService;
use Illuminate\Http\Request;
use App\Http\Requests\Campaign\CampaignCreateRequest;
use App\Http\Requests\Campaign\CampaignUpdateRequest;

class CampaignController extends Controller
{
    private $campaignService;

    public function __construct(CampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    public function options(Request $request)
    {
        return responder()->success($this->campaignService->list($request->all(), columns: ['id', 'name'], paginate: false));
    }

    public function index(Request $request)
    {
        return responder()->success($this->campaignService->list($request->all()));
    }

    public function store(CampaignCreateRequest $request)
    {

        $campaign = $this->campaignService->create($request->all());
        if ($campaign) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function update(CampaignUpdateRequest $request, $id)
    {

        $category = $this->campaignService->update($id, $request->all());
        if ($category) {
            return responder()->success();
        }
        return responder()->fail();
    }

    public function show($id)
    {
        return responder()->success($this->campaignService->detail($id));
    }

    public function activate($id)
    {
        $this->campaignService->activate($id);
        return responder()->success();
    }

    public function deactivate($id)
    {
        $this->campaignService->deactivate($id);
        return responder()->success();
    }
}
