<?php

namespace App\Services\Group;

use App\Repositories\Group\GroupRepository;
use Log;

class GroupService
{
    public function __construct(private GroupRepository $groupRepository)
    {
    }

    public function list(array $params = [], $columns = ['*'], $relationShip = [], $orderBy = ['id' => 'desc'], $paginate = true)
    {
        $excludeParentId = $params['excludeParentId'] ?? null;
        $dataGroup = $this->groupRepository->list($params, $columns, $relationShip, $orderBy, $paginate);

        if ($excludeParentId) {
            // Lấy danh sách các ID cần loại bỏ: chính nó + con cháu
            $descendantIds = $this->getDescendantIds($dataGroup, $excludeParentId);

            // Loại bỏ các ID này khỏi dataGroup
            $dataGroup = $dataGroup->filter(function ($item) use ($descendantIds) {
                return !in_array($item->id, $descendantIds);
            })->values();
        }

        return $dataGroup;
    }

    private function getDescendantIds(iterable $data, $parentId)
    {
        $descendants = [$parentId]; // Thêm chính nó vào danh sách loại bỏ

        foreach ($data as $item) {
            if ($item->parent_id == $parentId) {
                $descendants[] = $item->id;
                $descendants = array_merge($descendants, $this->getDescendantIds($data, $item->id));
            }
        }

        return $descendants;
    }

    public function create(array $data)
    {
        try {
            $data['status'] = (int)($data['status'] ?? 0) === 1 ? 1 : 0;
            $data['price'] = (int)($data['price'] ?? 0);
            $this->groupRepository->create($data);

            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }
        return false;
    }

    public function detail($id)
    {
        $groupData = $this->groupRepository
            ->with('sales')
            ->findWhereFirst(['id' => $id]);

        $groupData->employee_ids = $groupData->sales->pluck('id')->unique()->values()->all();

        // Nếu muốn giữ model object nhưng không show groupSales trong response:
        $groupData->makeHidden(['sales']);

        return $groupData;
    }

    public function update($id, array $data)
    {
        try {
            $data['status'] = (int)($data['status'] ?? 0) === 1 ? 1 : 0;
            $this->groupRepository->update($data, $id);

            return true;
        } catch (\Throwable $exception) {
            Log::error($exception);
        }

        return false;
    }

    public function getGroupByBusinessUnitType($businessUnitType)
    {
        return $this->groupRepository->list(params: ['business_unit_type' => $businessUnitType], paginate: false);
    }
}
