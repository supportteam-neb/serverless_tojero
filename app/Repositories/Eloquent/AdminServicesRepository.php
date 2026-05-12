<?php namespace App\Repositories\Eloquent;

use App\Repositories\Contract\AdminServicesInterface;

//use Illuminate\Support\Facades\DB;
use DB;

/**
 * Class BlogRepository
 *
 * @package App\Repositories\Repositories
 * @author  Ashish.Jain
 */
class AdminServicesRepository implements AdminServicesInterface
{

    /**
     * @var string
     */
    public $adminUsers = 'users';

    /**
     * Retrieve all item from the table.
     *
     * @return mixed
     */
    public function showAllUserData()
    {
        return DB::table($this->adminUsers)
                 ->select('id', 'name', 'address', 'city', 'state', 'zip', 'country', 'phone', 'email', 'is_admin',
                     'created_at', 'updated_at')
                 ->orderBy('id', 'DESC')
                 ->get();
    }

    /**
     * It will save the data into the database.
     *
     * @param $data
     * @return int
     */
    public function saveAUser($data)
    {
        return DB::table($this->adminUsers)->insertGetId($data);
    }

    /**
     * Edit a user
     *
     * @param $id
     * @param $sef
     * @return Application|Factory|View
     */
    public function editAUser($id, $sef)
    {
        return DB::table($this->editAUser())
                 ->select('id','name','password','address','zip','phone','')
                 ->where()
                 ->where()
                 ->first('');
    }
}
