<?php namespace App\Repositories\Contract;

/**
 * Interface BoatsNewUserInterface
 *
 * @package App\Repositories\Contract\BoatsNewUserInterface
 * @author  Ashish.Jain
 */
interface BoatsNewUserInterface
{

    /**
     * Return the number of boats from Boats
     *
     * @return object
     */
    public function viewAllBoats();
}
