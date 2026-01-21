<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Base Model
 * Equivalent to MY_Model in CodeIgniter
 */
abstract class BaseModel extends Model
{
    /**
     * Insert
     * @param array $data
     * @return int
     */
    public static function insertRecord(array $data): int
    {
        $model = new static();
        $model->fill($data);
        $model->save();
        return $model->id;
    }

    /**
     * Insert Batch
     * @param array $data
     * @return bool
     */
    public static function insertBatch(array $data): bool
    {
        return static::insert($data);
    }

    /**
     * Update
     * @param array $data
     * @param array $where
     * @return bool
     */
    public static function updateRecord(array $data, array $where = []): bool
    {
        $query = static::query();
        
        if (!empty($where)) {
            foreach ($where as $key => $value) {
                $query->where($key, $value);
            }
        }
        
        return $query->update($data) > 0;
    }

    /**
     * Get
     * @param array $where
     * @param array $select
     * @param array $orderBy
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function getRecords(array $where = [], array $select = [], array $orderBy = [])
    {
        $query = static::query();
        
        if (!empty($select)) {
            $query->select($select);
        }
        
        if (!empty($where)) {
            foreach ($where as $key => $value) {
                $query->where($key, $value);
            }
        }
        
        if (!empty($orderBy)) {
            foreach ($orderBy as $column => $direction) {
                $query->orderBy($column, $direction);
            }
        }
        
        return $query;
    }

    /**
     * Delete
     * @param array $where
     * @return bool
     */
    public static function deleteRecord(array $where = []): bool
    {
        if (empty($where)) {
            return false;
        }
        
        $query = static::query();
        foreach ($where as $key => $value) {
            $query->where($key, $value);
        }
        
        return $query->delete() > 0;
    }
}
