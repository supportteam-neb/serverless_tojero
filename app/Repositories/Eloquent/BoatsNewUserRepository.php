<?php namespace App\Repositories\Eloquent;

use App\Repositories\Contract\BoatsNewUserInterface;
use Illuminate\Support\Facades\DB;

/**
 * Class BoatsNewUserRepository
 *
 * @package App\Repositories\Repositories
 * @author  Ashish.Jain
 */
class BoatsNewUserRepository implements BoatsNewUserInterface
{

    /**
     * @var string
     */
    public $boatsTable = 'boat_modules';

    /**
     * Return the number of boats from Boats
     *
     * @return object
     */
    public function viewAllBoats()
    {
        return DB::table($this->boatsTable)
                 ->select('id', 'name', 'created_at', 'updated_at')
                 ->orderBy('name', 'asc')
                 ->get();
    }
}
