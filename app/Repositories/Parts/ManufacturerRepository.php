<?php namespace App\Repositories\Parts;

use Illuminate\Support\Facades\DB;

/**
 * Class ManufacturerRepository
 *
 * @package App\Repositories\Parts
 * @author  Aconnect
 */
class ManufacturerRepository implements ManufacturerInterface
{

    /**
     * Table name
     */
    var $table = 'part_manufacturer';

    /**
     * Retrieve all manufacturer item from the table.
     *
     * @return mixed
     */
    public function all()
    {
        return DB::table($this->table)->select('*')->orderBy('name', 'asc')->get();
    }

    /**
     * It will save the manufacturer data into the database.
     *
     * @param array $data
     * @return mixed
     */
    public function save(array $data)
    {
        return DB::table($this->table)->insertGetId($data);
    }

    /**
     * To edit the manufacturer.
     *
     * @param $id
     * @return mixed
     */
    public function edit($id)
    {
        return DB::table($this->table)->select('*')->where('id', $id)->first();
    }

    /**
     * To update the manufacturer.
     *
     * @param integer $id
     * @param array   $data
     * @return mixed
     */
    public function update(int $id, array $data)
    {
        return DB::table($this->table)->where('id', $id)->update($data);
    }

    /**
     * Delete a manufacturer.
     *
     * @param integer $id
     * @return mixed
     */
    public function delete(int $id)
    {
        return DB::table($this->table)->where('id', $id)->delete();
    }
}

