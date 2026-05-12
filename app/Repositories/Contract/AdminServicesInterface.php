<?php namespace App\Repositories\Contract;

/**
 * Interface AdminServicesInterface
 *
 * @package App\Repositories\Contract
 * @author  Ashish.Jain
 */
interface AdminServicesInterface
{

    /**
     * Retrieve all item from the table.
     *
     * @return mixed
     */
    public function showAllUserData();

    /**
     * It will save the data into the database.
     *
     * @param $data
     * @return mixed
     */
    public function saveAUser($data);

    /**
     * Edit a user
     *
     * @param $id
     * @param $sef
     * @return Application|Factory|View
     */
    public function editAUser($id, $sef);
}
