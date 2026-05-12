<?php namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Repositories\Contract\AdminServicesInterface;
use App\Repositories\Contract\BoatsNewUserInterface;
use App\Http\Requests\AdminServicesControllerRequest;

use App\Traits\AdminServicesTraits\ViewUsersTrait;
use App\Traits\AdminServicesTraits\AddAUserTrait;
use App\Traits\AdminServicesTraits\AdminDashboardTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Validator;

/**
 * Class AdminServices
 *
 * @package App\Http\Controller\Admin\AdminServicesController
 * @author  Ashish.Jain
 */
class AdminServicesController extends Controller
{

    /**
     * Traits, if needed
     */
    use ViewUsersTrait;
    use AddAUserTrait;
    use AdminDashboardTrait;

    /**
     * @var AdminServicesInterface
     */
    public $adminServices;

    /**
     * @var BoatsNewUserInterface
     */
    public $boatsNewUser;

    /**
     * AdminServicesController constructor
     *
     * @param AdminServicesInterface $adminServices
     * @param BoatsNewUserInterface  $boatsNewUser
     */
    public function __construct(AdminServicesInterface $adminServices, BoatsNewUserInterface $boatsNewUser)
    {
        $this->adminServices = $adminServices;
        $this->boatsNewUser = $boatsNewUser;
    }

    /**
     * Add a new user page
     *
     * @param BoatsNewUserInterface $boatsNewUser
     * @return object
     */
    public function addAUser(BoatsNewUserInterface $boatsNewUser): object
    {
        $data = $this->boatsNewUser->viewAllBoats();

        return view('admin.add_a_user', ['data' => $data]);
    }

    /**
     * To save the data into the database
     *
     * @param Request                        $request
     * @param AdminServicesControllerRequest $adminServicesControllerRequest
     * @return object
     */
    public function saveAUser(Request $request, AdminServicesControllerRequest $adminServicesControllerRequest)
    {
        $data = [
            'name'       => $request[ 'name' ],
            'address'    => $request[ 'address_1' ] . ' ' . $request[ 'address_2' ],
            'city'       => $request[ 'city' ],
            'state'      => $request[ 'state' ],
            'zip'        => $request[ 'zip' ],
            'country'    => $request[ 'country' ],
            'phone'      => $request[ 'phone' ],
            'email'      => $request[ 'email' ],
            'role'       => $request[ 'role' ],
            'password'   => Hash::make($request[ 'password' ]),
            'boats'      => implode(',', $request[ 'boats' ]),
            'percentage' => $request[ 'percentage' ],
            'sef'        => str_replace(' ', '-', strtolower($request[ 'name' ])),
            'created_at' => date('Y-m-d h:i:s'),
            'updated_at' => date('Y-m-d h:i:s'),
        ];

        dd($data);
        $db = $this->adminServices->saveAUser($data);

        return redirect(url('admin/services/add-a-user'), 201)->with('success', 'Success');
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

        return view('edit_a_user');
    }

    /**
     * Update the user
     *
     * @param Request                $request
     * @param AdminServicesInterface $adminServices
     * @param                        $id
     */
    public function updateAUser(Request $request, AdminServicesInterface $adminServices, $id)
    {

    }

    /**
     * View all the list of Users in the System
     *
     * @return object
     */
    public function viewUsers()
    {
        $data = $this->adminServices->showAllUserData();

        return view('admin.view_users', ['data' => $data]);
    }

    /**
     * Show the dashboard for Admin
     *
     * @return object
     */
    public function adminDashboard()
    {
        return view('admin.admin_dashboard');
    }
}
