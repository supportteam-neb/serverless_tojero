<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationMessageCenter;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;
use Session;

class PostController extends Controller
{

    /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct()
    {
        $this->middleware('permission:post-list|post-create|post-edit|post-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:post-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:post-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:post-delete', ['only' => ['destroy']]);
        $this->middleware('permission:post-news|post-list', ['only' => ['news']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if ( !$user->hasPermissionTo('post-create')) {
            abort(403, 'User does not have the right permissions.');
        }

        $posts = DB::table('posts')
                   ->select('posts.id', 'posts.title', 'posts.body', 'category', 'posts.sub_category',
                       'news_categories.name', 'posts.created_at', 'posts.updated_at',
                       'news_categories.name as sub')
                   ->join('news_categories', 'news_categories.id', '=', 'posts.category')
            //->join('news_categories', 'posts.sub_category', '=', 'news_categories.id')
                   ->orderBy('id', 'desc')->get();

        foreach ($posts as $key => $value) {
            if ($value->sub_category == "null" or $value->sub_category == null) {
                $value->newSubCategory = [];
            } else {
                $jsonDecode = json_decode($value->sub_category, true);
                if (is_array($jsonDecode)) {
                    $newsCategoriesQuery = DB::table('news_categories')->select('name')
                                             ->where('parent_category', 1)->whereIn('id', $jsonDecode)
                                             ->get()->toArray();
                    $newSubCategory = [];
                    foreach ($newsCategoriesQuery as $item) {
                        $newSubCategory[] = $item->name;
                    }

                    $value->newSubCategory = $newSubCategory;
                }
            }
        }

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $newsCategory = DB::table('news_categories')
                          ->select('id', 'name')
                          ->where('parent_category', 0)->get();

        return view('posts.create', ['categories' => $newsCategory]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title'    => 'required',
            'body'     => 'required',
            'category' => 'required',
            //'sub_category' => 'required',
        ]);

        $subCategory = $request->input('sub_category');
        $input = [
            'title'        => $request->input('title'),
            'body'         => $request->input('body'),
            'category'     => $request->input('category'),
            'sub_category' => json_encode($subCategory),
            'user_id'      => Auth::id(),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        $db = DB::table('posts')->insertGetId($input);

        //$input = $request->except(['_token']);
        //$input[ 'user_id' ] = Auth::id();

        //Post::create($input);

        $name = Auth::user()->name;
        $log = $name . " added News: <b>" . $request->title . '</b>';
        \LogActivity::addToLog($log, $type = 'news');
        if ($subCategory == null) {
            NotificationMessageCenter::adminNotification(Auth::id(), $db, 'news-admin',
                $request->input('title'), '#schedule');
            NotificationMessageCenter::newsNotification($db, 'news-user', $subCategory,
                $request->input('title'), '#schedule');
        } else {
            NotificationMessageCenter::adminNotification(Auth::id(), $db, 'news-admin',
                $request->input('title'), '#home');
            NotificationMessageCenter::newsNotification($db, 'news-user', $subCategory,
                $request->input('title'), '#home');
        }
        if ($request->redirect == 'on') {
            return redirect()->route('posts.index')->with('success', 'News Created successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect()->route('posts.create')->with('success', 'News Created successfully.');
        }

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
//        $post = Post::find($id);
//
//        return view('posts.show', compact('post'));
        $user = Auth::user();
        if ( !$user->hasPermissionTo('post-create')) {
            abort(403, 'User does not have the right permissions.');
        }

        $post = DB::table('posts')
                  ->select('posts.id', 'posts.title', 'posts.body', 'category', 'sub_category',
                      'news_categories.name', 'posts.created_at', 'posts.updated_at', 'news_categories.name as sub')
                  ->join('news_categories', 'news_categories.id', '=', 'posts.category')
            //->join('news_categories', 'news_categories.id', '=', 'posts.sub_category')
                  ->where('posts.id', $id)->first();

        $listSubCategory = [];
        $jsonDecode = json_decode($post->sub_category);
        if ($jsonDecode != null && is_array($jsonDecode)) {
            $subCategory = DB::table('news_categories')->select('name')
                             ->whereIn('id', $jsonDecode)->get()->toArray();
            foreach ($subCategory as $category) {
                $listSubCategory[] = ' <label class="badge badge-dark">' . $category->name . '</label>';
            }
        }

        return view('posts.show', ['post' => $post, 'details' => '', 'sub_category' => $listSubCategory]);
    }

    public function viewAdminNews(Request $request, $id)
    {
        $user = Auth::user();
        $users = json_decode($user->news);
        $user = Auth::user();
        if ( !$user->hasPermissionTo('post-create')) {
            abort(403, 'User does not have the right permissions.');
        }
        //DB::enableQueryLog();
        $post = DB::table('posts')
                  ->select('posts.id', 'posts.title', 'posts.body', 'category', 'posts.sub_category',
                      'news_categories.name', 'posts.created_at',
                      'posts.updated_at', 'news_categories.name as sub')->where('posts.id', $id)
                  ->join('news_categories', 'news_categories.id', '=', 'posts.category')
                  ->first();
        $post = json_decode(json_encode($post), true);
        //dd(DB::getQueryLog());

        $finalOutputForManufacturer = [];
        $finalOutputForHullplan = [];

        if ($post[ 'sub' ] == 'Manufacturer') {
            $jsonDecode = json_decode($post[ 'sub_category' ]);

            if (is_array($jsonDecode) and $users != null) {
                $intersect = array_intersect($users, $jsonDecode);
                if ($intersect == true) {
                    $newsName = DB::table('news_categories')->select('name')
                                  ->whereIn('id', $jsonDecode)->get()->toArray();
                    $newsName = json_decode(json_encode($newsName), true);
                    $post[ 'modules' ] = $newsName;
                    $finalOutputForManufacturer[] = $post;
                }
            }
        }
        if ($post[ 'sub' ] == 'Hullplan') {
            $finalOutputForHullplan[] = $post;
        }

        return view('posts.news-notification-admin', ['post' => $post]);
    }

    /**
     * Helps for News user
     *
     * @param Request $request
     * @param         $id
     */
    public function viewUserNews(Request $request, $id)
    {
        $user = Auth::user();
        $users = json_decode($user->news);
        $user = Auth::user();

        //DB::enableQueryLog();
        $post = DB::table('posts')
                  ->select('posts.id', 'posts.title', 'posts.body', 'category', 'posts.sub_category',
                      'news_categories.name', 'posts.created_at',
                      'posts.updated_at', 'news_categories.name as sub')->where('posts.id', $id)
                  ->join('news_categories', 'news_categories.id', '=', 'posts.category')
                  ->first();
        $post = json_decode(json_encode($post), true);
        $roles = $user->getRoleNames()->toArray();
        if ($roles[ 0 ] == 'SuperAdmin' || $roles[ 0 ] == 'master') {
            return view('posts.news-notification', ['post' => $post]);
        }
        //dd(DB::getQueryLog());
        if ($post == null) {
            abort(403, 'Data is not available');
        }
        if ($users == null) {
            abort(403, 'You do not have Rights to Access it');
        }

        $finalOutputForManufacturer = [];
        $finalOutputForHullplan = [];

        if ($post[ 'sub' ] == 'Manufacturer') {
            $jsonDecode = json_decode($post[ 'sub_category' ]);
            if ( !count(array_intersect($users, $jsonDecode)) > 0) {
                abort(403, 'You do not have Rights to Access it');
            }
            if (is_array($jsonDecode) and $users != null) {
                $intersect = array_intersect($users, $jsonDecode);
                if ($intersect == true) {
                    $newsName = DB::table('news_categories')->select('name')
                                  ->whereIn('id', $jsonDecode)->get()->toArray();
                    $newsName = json_decode(json_encode($newsName), true);
                    $post[ 'modules' ] = $newsName;
                    $finalOutputForManufacturer[] = $post;
                }
            }
        }
        if ($post[ 'sub' ] == 'Hullplan') {
            $finalOutputForHullplan[] = $post;
        }

        return view('posts.news-notification', ['post' => $post]);
    }

    public function news()
    {
        $user = DB::table('users')->select('id', 'news')->where('id', Auth::id())->first();

        $users = json_decode($user->news);

        //DB::enableQueryLog();
        $post = DB::table('posts')
                  ->select('posts.id', 'posts.title', 'posts.body', 'category', 'posts.sub_category',
                      'news_categories.name', 'posts.created_at',
                      'posts.updated_at', 'news_categories.name as sub')
                  ->join('news_categories', 'news_categories.id', '=', 'posts.category')
                  ->orderBy('posts.id', 'DESC')->get()->toArray();
        //dd(DB::getQueryLog());

        $finalOutputForManufacturer = [];
        $finalOutputForHullplan = [];
        foreach ($post as $value) {
            if ($value->sub == 'Manufacturer') {
                $jsonDecode = json_decode($value->sub_category);
                if (is_array($jsonDecode) and $users != null) {
                    $intersect = array_intersect($users, $jsonDecode);
                    if ($intersect == true) {
                        $newsName = DB::table('news_categories')->select('name')
                                      ->whereIn('id', $jsonDecode)->get()->toArray();
                        $value->modules = $newsName;
                        $finalOutputForManufacturer[] = $value;
                    }
                }
            }
            if ($value->sub == 'Hullplan') {
                $finalOutputForHullplan[] = $value;
            }
        }

        //dd($final);
        return view('posts.news', ['posts' => $finalOutputForManufacturer, 'hullplan' => $finalOutputForHullplan]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //$post = Post::find($id);
        //DB::enableQueryLog();
        $post = DB::table('posts')
                  ->select('posts.id', 'posts.title', 'posts.body', 'category', 'sub_category', 'news_categories.name')
                  ->join('news_categories', 'news_categories.id', '=', 'posts.category')
                  ->where('posts.id', $id)->first();

        $newsCategory = DB::table('news_categories')
                          ->select('id', 'name')
                          ->where('parent_category', 0)->get();

        $subCategory = json_decode($post->sub_category);

        $details = DB::table('news_categories')
                     ->select('id', 'name', 'parent_category')
                     ->where('parent_category', $post->category)->get();

        return view('posts.edit',
            ['post' => $post, 'details' => $details, 'categories' => $newsCategory, 'sub_category' => $subCategory]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'body'     => 'required|string',
            'category' => 'required|integer',
        ]);

        $post = Post::findOrFail($id); // Will automatically return 404 if not found

        $oldTitle    = $post->title;
        $oldCategory = (int) $post->category;
        $newCategory = (int) $request->input('category');

        $post->title        = $request->input('title');
        $post->body         = $request->input('body');
        $post->category     = $newCategory;
        $post->sub_category = json_encode($request->input('sub_category', []));
        $post->user_id      = Auth::id();

        $post->save();

        // Prepare change logs
        $titleLog = $oldTitle !== $post->title
            ? "<br>Changed the Title from <b>{$oldTitle}</b> to <b>{$post->title}</b>" : '';

        $categoryLog = '';
        if ($oldCategory !== $newCategory) {
            $from = $oldCategory === 1 ? 'Manufacturer' : 'HullPlan';
            $to   = $newCategory === 1 ? 'Manufacturer' : 'HullPlan';
            $categoryLog = "<br>Changed the Category from <b>{$from}</b> to <b>{$to}</b>";
        }

        // Log the change if anything was updated
        if ($titleLog || $categoryLog) {
            $logMessage = Auth::user()->name . ' with ID ' . Auth::id() . ' has updated:' . $titleLog . $categoryLog;
            \LogActivity::addToLog($logMessage, 'news');
        }

        NotificationMessageCenter::newsUpdateNotification($post->id, $post->title);

        // Redirect logic
        return match ($request->redirect) {
        'on'  => redirect()->route('posts.index')->with('success', 'News updated successfully.'),
        'off' => redirect('/posts/' . $id . '/edit')->with('success', 'News updated successfully.'),
        default => redirect()->route('posts.index')->with('success', 'News updated successfully.'),
    };
}

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $post = Post::find($id);

        $name = Auth::user()->name;
        $log = $name . " Deleted news " . $post->title;
        \LogActivity::addToLog($log, $type = 'news');

        Post::find($id)->delete();


        return redirect()->route('posts.index')
                         ->with('success', 'News Deleted successfully.');
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;

            $image = $request->file('upload');
           // Storage::disk('s3')->put($env . '/' . 'newsupload/' . $fileName,file_get_contents($image));


             $request->file('upload')->move(public_path('images'), $fileName);
        //    $request->file('upload')->move(storage_path('app/uploads/'), $fileName);
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('images/' . $fileName);
           // $url = 'https://hullplan.s3.ap-southeast-2.amazonaws.com/'.$env . '/' . 'newsupload/' . $fileName;
            // $url = storage_path('app/uploads/'.$fileName);
            $msg = 'Image successfully uploaded';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

            @header('Content-type: text/html; charset=utf-8');
            echo $response;
        }
    }

    public function ShowImages($file)
    {
        if (Auth::id()) {
            $path = storage_path('app/uploads/' . $file);
            if (file_exists($path)) {
                return response()->file($path, array('Content-Type' => 'image/jpeg'));
            }
        } else {

            abort(404, 'No image available');
        }


    }

    /**
     * @param Request $request
     */
    public function indexCategory(Request $request)
    {
        $user = Auth::user();
        if ( !$user->hasPermissionTo('post-create')) {
            abort(403, 'User does not have the right permissions.');
        }

        $parentCategory = DB::table('news_categories')->select('id', 'name', 'parent_category')
                            ->where('parent_category', 0)->orderBy('id', 'desc')->get()->toArray();
        $parentCategory = json_decode(json_encode($parentCategory), true);

        $childCategory = DB::table('news_categories')
                           ->select('id', 'name', 'parent_category')
                           ->where('parent_category', '!=', 0)
                           ->orderBy('id', 'desc')
                           ->get()->toArray();
        $childCategory = json_decode(json_encode($childCategory), true);

        foreach ($parentCategory as $parent) {
            foreach ($childCategory as $key => $child) {

                if ($child[ 'parent_category' ] == $parent[ 'id' ]) {
                    $child[ 'sub_category' ] = $parent[ 'name' ];
                    $childCategory[ $key ] = $child;
                }
            }

        }
        $childCategory = array_merge($parentCategory, $childCategory);

        //$childCategory = array_reverse($childCategory);

        return view('posts.new-category_index', ['category' => $childCategory]);
    }

    public function createCategory(Request $request)
    {
        $user = Auth::user();
        if ( !$user->hasPermissionTo('post-create')) {
            abort(403, 'User does not have the right permissions.');
        }

        $parentCategory = DB::table('news_categories')->select('id', 'parent_category', 'name')
                            ->where(['parent_category' => 0])->get();

        return view('posts.new-category_create', ['category' => $parentCategory]);
    }

    public function postCategory(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);

        $requestData = $request->all();
        if ($requestData[ 'parent' ] == -1 || $requestData[ 'parent' ] == "") {
            $requestData[ 'parent' ] = 0;
        } else {

        }

        $data = [
            'name'            => $requestData[ 'name' ],
            'parent_category' => $requestData[ 'parent' ],
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ];
        //dd($request->all());

        $store = DB::table('news_categories')->insertGetId($data);

        /* Code to Add New Boats TO below Roles in boats fields for access */
        $allusers =  User::whereHas('roles', function ($query) { $query->whereIn('name', ['Admin', 'SuperAdmin','master']); })->get()->toArray();


        foreach ($allusers as $record) {


            $userdata = json_decode($record['news'], true) ?? []; // Decode JSON (or set empty array)

            if (!in_array($store, $userdata)) {
                $userdata[] = $store; // Add new boat ID if not already present
            }

            $modules = DB::table('users')
                         ->where('id', $record['id'])
                         ->update([
                             'news'     => json_encode($userdata),
                         ]);
        }

        $log = Auth::user()->name.' has Created Post Category';
        \LogActivity::addToLog($log, $type = 'news');
        return redirect()->route('posts.indexCategory')
                         ->with('success', 'Category Created successfully.');
    }

    public function newsSubCategories(Request $request, $id)
    {
        return DB::table('news_categories')->select('id', 'name', 'parent_category')
                 ->where('parent_category', $id)->get();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroyCategory($id)
    {
        $db = DB::table('news_categories')->where('id', $id)->delete();
        //$post = Post::find($id);

        $name = Auth::user()->name;
        $log = $name . " Deleted news " . $id;
        \LogActivity::addToLog($log, $type = 'news');

        //Post::find($id)->delete();


        return redirect()->route('posts.indexCategory')
                         ->with('success', 'News Deleted successfully.');
    }

    public function editCategory(Request $request, $id)
    {
        $db = DB::table('news_categories')->select('id', 'name', 'parent_category')->where('id', $id)->first();

        //$categories = DB::table('news_categories')->select('id', '');

        return view('posts.new-category_edit', ['category' => $db]);
    }

    public function updateCategory(Request $request, $id)
    {
        $name = $request->name;
        $db = DB::table('news_categories')->where(['id' => $id])->update(['name' => $name]);

        return redirect()->route('posts.indexCategory')
                         ->with('success', 'Category Successfully Updated');
    }

    /**
     * Get no of HullPan news
     *
     * @param Request $request
     * @return
     */
    public function getHullPlanHelpMenu(Request $request)
    {
        $total = 9;
        $category = 2;

        return DB::table('posts')->select('id', 'title', 'body', 'category', 'user_id', 'updated_at')
                 ->where(['category' => $category])->limit($total)->orderBy('id', 'DESC')->get()->toArray();
    }

    /**
     * Get ingle Hullplan details
     *
     * @param Request $request
     * @param         $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function getHullPlanDetails(Request $request, $id)
    {
        $category = 2;
        $result = DB::table('posts')->select('id', 'title', 'body', 'category', 'user_id', 'created_at')
                    ->where(['category' => $category, 'id' => $id])->first();

        return view('posts.single-hullplan-news', compact('result'));
    }

    /**
     * Get all Hullplan details
     *
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function getHullPlanNews(Request $request)
    {
        $category = 2;
        $hullplan = DB::table('posts')->select('id', 'title', 'body', 'category', 'user_id', 'created_at')
                      ->where(['category' => $category])->orderBy('id', 'DESC')->get();

        return view('posts.hullplan-news', compact('hullplan'));
    }

    /**
     * DataTable method. Not in used for now
     *
     * @param Request $request
     * @return void
     * @throws \Exception
     */
    public function viewAllPosts(Request $request)
    {
        if ($request->ajax()) {


            $data = DB::table('posts')
                      ->where(function ($query) use ($request) {
                          $query->where('category', '=', 2);
                      })
                      ->select('posts.*')
                      ->orderBy('posts.updated_at', 'DESC');

            return DataTables::of($data)
                             ->addIndexColumn()
//                             ->filter(function ($query) use ($request) {
//                                 if ( !empty($request->get('search'))) {
//                                     $query->orwhere('posts.category', 'like', "%{$request->get('search')}%");
//                                 }
//                             })
                             ->editColumn('body', function ($row) {
                                 return html_entity_decode($row->body);
                             })
                             ->rawColumns(['id'])
                             ->make(true);
        }
    }
}
