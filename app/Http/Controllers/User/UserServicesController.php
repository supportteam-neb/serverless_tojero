<?php namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Repositories\Contract\UserServicesInterface;

use App\Traits\UserServicesTraits\LibrariesTrait;
use App\Traits\UserServicesTraits\UserDashboardTrait;
use App\Traits\UserServicesTraits\BoatOrderTrait;

/**
 * Class LoginController
 *
 * @package App\Http\Controllers\User\UserServicesController
 * @author  Ashish.Jain
 */
class UserServicesController extends Controller
{

    /**
     * Traits
     */
    use LibrariesTrait;
    use UserDashboardTrait;
    use BoatOrderTrait;

    /**
     * @var UserServicesInterface
     */
    public $userServices;

    /**
     * UserServicesInterface constructor
     *
     * @param UserServicesInterface $userService
     */
    public function __construct(UserServicesInterface $userService)
    {
        $this->userServices = $userService;
    }

    /**
     * Libraries services
     *
     * @return object
     */
    public function libraries()
    {
        return view('user.libraries');
    }

    /**
     * Boat Order
     *
     * @return object
     */
    public function boatOrder()
    {
        return view('user.boat_order');
    }

    /**
     * Dashboard for Users
     *
     * @return object
     */
    public function dashboard(Request $request)
    {
        return view('user.dashboard');
    }
}
