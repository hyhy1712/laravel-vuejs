<?php

namespace App\Repositories\Traits;

use Carbon\Carbon;

/**
 * @mixin \App\Repositories\BaseRepository
 */
trait Filterable
{
    public function list(
        $params = [],
        $columns = ['*'],
        $relationShip = [],
        $orderBy = ['id' => 'desc'],
        $paginate = true,
        $getBuilder = false
    )
    {
        $this->prepareParams($params);
        $this->with($relationShip);
        $this->applyOrderBy($orderBy);
        $this->select($columns);

        if ($this->isWhereByKeyword($params)) {
            $this->applyOrWhere($this->getOrWhereConditions($params));
        } else {
            $this->applyAdvancedFilters($params);
            $this->filter($params);
        }

        if ($getBuilder) {
            $builder = $this->getModel();
            $this->resetModel();
            return $builder;
        }

        return $paginate ? $this->findWherePaginate(limit: $params['limit'] ?? null) : $this->findWhere();
    }

    protected function applyAdvancedFilters($params): void
    {
    }

    protected function getOrWhereConditions($params): array
    {
        return [];
    }

    protected function getDateTimeRangeFields(): array
    {
        return [];
    }

    protected function prepareParams(&$params): void
    {
        $this->convertDateTimeRangeField($params);
    }

    private function convertDateTimeRangeField(&$params)
    {
        $inputDateFormat = 'd/m/Y';
        $outputDateFormat = 'Y-m-d H:i:s';

        foreach ($this->getDateTimeRangeFields() as $field => $rangeField) {
            if (!empty($params[$rangeField])) {
                $dates = explode(' ', $params[$rangeField]);
                list($from, $to) = $dates;

                unset($params[$rangeField]);
                $params[$field] = [
                    Carbon::createFromFormat($inputDateFormat, $from)->startOfDay()->format($outputDateFormat),
                    Carbon::createFromFormat($inputDateFormat, $to)->endOfDay()->format($outputDateFormat)
                ];
            }
        }
    }

    private function isWhereByKeyword($params)
    {
        return isset($params['keyword']);
    }
}
