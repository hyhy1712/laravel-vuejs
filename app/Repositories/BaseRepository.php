<?php

namespace App\Repositories;

use Prettus\Repository\Eloquent\BaseRepository as L5Repository;

abstract class BaseRepository extends L5Repository
{
    const CONDITION_FILTER_FIELD_ISSET = 'isset';
    const CONDITION_FILTER_FIELD_NOT_EMPTY = 'not_empty';

    protected $filterFields = [];

    public function findWhereForUpdate(array $where, $columns = ['*'])
    {
        $this->applyConditions($where);
        $results = $this->model->lockForUpdate()->first($columns);
        $this->resetModel();

        return $this->parserResult($results);
    }

    public function findWhereFirst(array $where = [], $orderBy = ['id' => 'desc'], $columns = ['*'])
    {
        $this->applyConditions($where);
        $this->applyOrderBy($orderBy);
        return $this->first($columns);
    }

    public function findWhere(array $where = [], $orderBy = ['id' => 'desc'], $columns = ['*'])
    {
        $this->applyOrderBy($orderBy);
        return parent::findWhere($where, $columns);
    }

    public function findWherePaginate(array $where = [], $limit = null, $orderBy = ['id' => 'desc'], $columns = ['*'])
    {
        $this->applyConditions($where);
        $this->applyOrderBy($orderBy);
        return $this->paginate($limit, $columns);
    }

    public function filter($params)
    {
        $where = [];

        foreach ($this->filterFields as $input => $field) {

            if (is_array($field)) {
                list($condition, $operator, $field) = $field;
            } else {
                $condition = self::CONDITION_FILTER_FIELD_ISSET;
                $operator = '=';
            }

            $isFilter = false;

            switch ($condition) {
                case self::CONDITION_FILTER_FIELD_NOT_EMPTY:
                    if (!empty($params[$input])) {
                        $isFilter = true;
                    }
                    break;
                case self::CONDITION_FILTER_FIELD_ISSET:
                    if (isset($params[$input])) {
                        $isFilter = true;
                    }
                    break;
            }

            if ($isFilter) {
                $inputValue = $params[$input];
                switch (strtolower($operator)) {
                    case 'like':
                        $rawField = $field;
                        $field = str_replace('%', '', $field);
                        $inputValue = str_replace($field, $inputValue, $rawField);
                        break;
                }
                $where[$field] = [$field, $operator, $inputValue];
            }
        }

        $this->applyConditions($where);
        return $this;
    }

    protected function applyOrderBy($orderBy)
    {
        foreach ($orderBy as $field => $direction) {
            $this->orderBy($field, $direction);
        }
    }

    protected function applyOrWhere($orWhere)
    {
        foreach ($orWhere as $condition) {
            $this->model = $this->model->where(function ($query) use ($condition) {
                foreach ($condition as $field => $value) {
                    if (is_array($value)) {
                        list($field, $conditionWhere, $val) = $value;
                        switch (strtoupper($conditionWhere)) {
                            case 'IN':
                                $query->orWhereIn($field, $val);
                                break;
                            case 'NOT_IN':
                                $query->orWhereNotIn($field, $val);
                                break;
                            default:
                                $query->orWhere($field, $conditionWhere, $val);
                                break;
                        }
                    } else {
                        $query->orWhere($field, '=', $value);
                    }
                }
            });
        }
    }
}

