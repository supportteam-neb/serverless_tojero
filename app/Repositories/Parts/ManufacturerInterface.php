<?php namespace App\Repositories\Parts;

/**
 * Interface ManufacturerInterface
 *
 * @package App\Repositories\Parts
 * @author  Aconnect
 */
interface ManufacturerInterface
{

    /**
     * Retrieve all manufacturer item from the table.
     *
     * @return mixed
     */
    public function all();

    /**
     * It will save the manufacturer data into the database.
     *
     * @param array $data
     * @return void
     */
    public function save(array $data);

    /**
     * To edit the manufacturer.
     *
     * @param $id
     * @return mixed
     */
    public function edit($id);

    /**
     * To update the manufacturer.
     *
     * @param integer $id
     * @param array   $data
     * @return void
     */
    public function update(int $id, array $data);

    /**
     * Delete a manufacturer.
     *
     * @param integer $id
     * @return mixed
     */
    public function delete(int $id);

}
