<?php

namespace App\Http\Controllers;

use App\Models\Fileextension;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Role;
use App\Models\LibrariesModel;
use Illuminate\Support\Facades\Storage;
use File;
use ZipArchive;
use Str;
use Illuminate\Support\Facades\Cache;

class LibrariesController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:libraries-list|libraries-add|libraries-edit',
            ['only' => ['index', 'store', 'show', 'getFilePaths','treegrid']]);
        $this->middleware('permission:libraries-add', ['only' => ['create', 'store']]);
        $this->middleware('permission:libraries-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:libraries-edit', ['only' => ['destroy']]);
        //$this->middleware('permission:libraries-index', ['only' => ['index']]);


    }

    public function index(Request $request)
    {

        $data = LibrariesModel::orderBy('id', 'desc')->simplePaginate(15);

        return view('library.index', compact('data'));
    }

    public function create()
    {

        return view('library.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:libraries_models,name',
        ]);
        $input = $request->all();


        $boats = LibrariesModel::create($input);

        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        //$parent_folder = "libraries_".$organizationkey."/shares";
        $parent_folder = "libraries/shares";
        // $parent_folder = $env . '/' ."libraries/shares";
        $folder_name = $input[ 'name' ];
        $folder_to_create = $parent_folder . "/" . $folder_name;
        Storage::disk('s3')->makeDirectory($env.'/'.$folder_to_create);

        $type = $folder_name;
        $db = [
            'location'      => $folder_to_create,
            'location_new'  => $folder_to_create,
            'file_size'     => '0',
            'last_modified' => date('Y-m-d H:i:s'),
            'type'          => $type,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];
        $insert = DB::table('documents_tree')->insertGetId($db);


        /* Code to Add New Boats TO below Roles in boats fields for access */
        $allusers =  User::whereHas('roles', function ($query) { $query->whereIn('name', ['Admin', 'SuperAdmin','master']); })->get()->toArray();


        foreach ($allusers as $record) {


            $userdata = json_decode($record['libraries'], true) ?? []; // Decode JSON (or set empty array)

            if (!in_array($insert, $userdata)) {
                $userdata[] = $insert; // Add new boat ID if not already present
            }

            $modules = DB::table('users')
                         ->where('id', $record['id'])
                         ->update([
                             'libraries'     => json_encode($userdata),
                         ]);
        }



        $name = Auth::user()->name;
        $log = $name . " added new Library <b>" . $request->input('name') . '</b>';
        \LogActivity::addToLog($log, $type = 'library');

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('library.index')
                             ->with('success', 'Library Created successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect()->route('library.create')->with('success', 'Library Created successfully.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {

        $boats = LibrariesModel::find($id);

        return view('library.edit', compact('boats'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int     $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required|unique:libraries_models,name',
        ]);

        $input = $request->all();

        $boats = LibrariesModel::find($id);
        $oldBoat = $boats->name;

        $boats->update($input);
        $oldboatname = $boats->name;

        $name = Auth::user()->name;
        $log = $name . " Updated Library From <b>" . $oldBoat . "</b> to <b>" . $request->input('name') . '</b>';
        \LogActivity::addToLog($log, $type = 'library');

        if ($input[ 'redirect' ] == 'on') {
            return redirect()->route('library.index')
                             ->with('success', 'Library Updated successfully.');
        } elseif ($input[ 'redirect' ] == 'off') {
            return redirect('/library/' . $boats->id . '/edit')->with('success', 'Library Updated successfully.');
        }

        return redirect()->route('library.index')
                         ->with('success', 'Library Updated successfully.');
    }

    public function destroy($id)
    {

        $boatname = LibrariesModel::find($id);

        $name = Auth::user()->name;
        $log = $name . " Deleted Library <b>" . $boatname->name . '</b>';
        \LogActivity::addToLog($log, $type = 'boat');
        LibrariesModel::find($id)->delete();
        DB::table('documents_tree')
          ->where('type', '=', $boatname->name)
          ->delete();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        Storage::disk('s3')->deleteDirectory($env . '/libraries/shares/' . $boatname->name);

        return redirect()->route('library.index')
                         ->with('success', 'Library Deleted successfully.');
    }

    public function treeview()
    {
        $assined = DB::table('assign_extensions')->select('file_limit','extensions','file_no')->where('type', '=', 'documents')->first();
        $file_limit = @$assined->file_limit;
        $extensions = json_decode(@$assined->extensions);

        if(empty($extensions))
        {
            $extensions = array();
        }
        $exts = DB::table('fileextensions')->whereIn('id', $extensions)->pluck('extension')->toArray();
        $extns = implode(",", $exts);

        $file_no = @$assined->file_no;

        if($file_no == "")
        {
            $file_no = 0;
        }
        if($extns == "")
        {
            $extns = ".text";
        }
        if($file_limit == "")
        {
            $file_limit = 0;
        }
        return view('library.tree',compact('file_limit','extns','file_no'));
    }

    public function treegrid()
    {

        $organizationkey = Session::get('organization_key');
        return view('library.treegrid',compact('organizationkey'));
    }

    public function treegridscan()
    {
        $organizationKey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationKey;
        $dir = "files";

        $user = Auth::user();
        $allowedBoats = [];

        $userLibraries = DB::table('users')
            ->select('libraries')
            ->where('id', $user->id)
            ->value('libraries');

        $libraryIds = json_decode($userLibraries, true);

        if (is_array($libraryIds)) {
            $allowedBoats = DB::table('libraries_models')
                ->whereIn('id', $libraryIds)
                ->pluck('name')
                ->toArray();
        }

        $allFiles = DB::table('documents_tree')
            ->whereIn('type', $allowedBoats)
            ->get()
            ->map(function ($item) {
                $item->location = str_replace('libraries/shares/', '', $item->location);
                return (array)$item;
            })
            ->toArray();

        $folderStructure = $this->parse_paths_of_files($allFiles);
        $response = $this->scan($folderStructure);

        return response()->json([
            "name"  => "files",
            "type"  => "folder",
            "path"  => $dir,
            "items" => $response
        ]);
    }



    private function parse_paths_of_files(array $files): array
    {
        $result = [];

        foreach ($files as $item) {
            $pathParts = explode('/', $item['location']);
            $current = &$result;

            // Build nested folders
            foreach (array_slice($pathParts, 0, -1) as $part) {
                if (!isset($current[$part])) {
                    $current[$part] = [];
                }
                $current = &$current[$part];
            }

            // Add file
            $filename = end($pathParts);
            if (pathinfo($filename, PATHINFO_EXTENSION)) {
                $current[] = [
                    'name' => $filename,
                    'type' => 'file',
                    'path' => $item['location'],
                    'size' => $item['file_size'],
                    'id'   => $item['id'],
                ];
            }
        }

        return $result;
    }



    private function scan($dir, $parent = '')
    {
        $files = [];

        if (is_array($dir)) {
            ksort($dir);
        }

        foreach ($dir as $key => $value) {
            if (!is_int($key)) {
                $path = trim($parent . '/' . $key, '/');
                $files[] = [
                    "name"  => $key,
                    "type"  => "folder",
                    "path"  => "files/" . $path,
                    "items" => $this->scan($value, $path)
                ];
            } else {
                $files[] = $value;
            }
        }

        // Sort files/folders alphabetically by name
       // usort($files, fn($a, $b) => strcmp(strtolower($a['name']), strtolower($b['name'])));

    return $files;
}



    public
    function getFilePaths()
    {
        //file paths
        //    $myArr = array("E:/SLIIT/2nd year/testfile.pdf", "E:/Apiit/file/cd/edit.pdf", "E:/SLIIT/file/cd/new/pro.pdf");


        $users = Auth::user();
        $allowedfolders = array();
        $allowed_boats = array();
        if (/*$users->hasRole('admin') || $users->hasRole('Admin') ||*/ $users->hasRole('SuperAdmin') || $users->hasRole('master')) {

            $is_admin = 1;
            $allowedfolders = DB::table('libraries_models')->pluck('name')->toArray();

            foreach ($allowedfolders as $allowedfolder) {

                $boat_name = $allowedfolder;

               /* $boat_name = explode(" ", $boat_name);
                $allowed_boats[] = $boat_name[ 0 ];*/

                $allowed_boats[] = $boat_name;
            }

        }elseif ($users->hasRole('admin') || $users->hasRole('Admin')) {

            $is_admin = 1;
            // echo  Auth::id();
            $user = DB::table('users')->select('id', 'libraries')->where('id', Auth::id())->first();
            $boat = json_decode($user->libraries, true);


            if (is_array($boat)) {

                $allowedfolders = DB::table('libraries_models')->whereIn('id', $boat)->pluck('name')->toArray();

                foreach ($allowedfolders as $allowedfolder) {

                    $boat_name = $allowedfolder;

                    //$boat_name = explode(" ", $boat_name);
                    //$allowed_boats[] = $boat_name[ 0 ];
                    $allowed_boats[] = $boat_name;
                }

            } else {
                $allowed_boats = array();
            }
        } else {
            $is_admin = 0;
            // echo  Auth::id();
            $user = DB::table('users')->select('id', 'libraries')->where('id', Auth::id())->first();
            $boat = json_decode($user->libraries, true);


            if (is_array($boat)) {

                $allowedfolders = DB::table('libraries_models')->whereIn('id', $boat)->pluck('name')->toArray();

                foreach ($allowedfolders as $allowedfolder) {

                    $boat_name = $allowedfolder;

                    //$boat_name = explode(" ", $boat_name);
                    //$allowed_boats[] = $boat_name[ 0 ];
                    $allowed_boats[] = $boat_name;
                }

            } else {
                $allowed_boats = array();
            }

        }

        $items = DB::table('documents_tree')->select('*')->whereIn('type', $allowed_boats)->get()->toArray();

        echo json_encode($items);

        die;

        $storage = Storage::disk('s3');
        $client = $storage->getAdapter()->getClient();
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        $awsarray = array();
        $objects = $client->getPaginator('ListObjects', ['Bucket' => "tojerobucket1739249048", "Prefix" => "$env/libraries/shares/ATX"]);
        foreach ($objects as $listResponse) {
            // $items = $listResponse->search("Contents[?starts_with(Key,'path/to/folder/')]");

            $itemsarray = array();
            $items = $listResponse->search("Contents[*]");
            foreach ($items as $item) {
                // echo $item['Key'] . PHP_EOL;

                $namekey = $item[ 'Key' ];
                $lastmodified = $item[ 'LastModified' ]->format(\DateTime::ISO8601);
                $size = $item[ 'Size' ];

                $itemsarray[ 'name' ] = rtrim($namekey, "/");;
                //   $itemsarray[ 'lastmodified' ] = date("F jS, Y", strtotime($lastmodified));;
                $itemsarray[ 'lastmodified' ] = date("Y-m-d H:i:s", strtotime($lastmodified));
                $itemsarray[ 'size' ] = $size;

                $awsarray[] = $itemsarray;
            }
        }

        // print_r($awsarray); die;
        // print_r(json_encode($awsarray)); die;


        /*  die;
          $command = $client->getCommand('ListObjects');
          $command['Bucket'] = "hullplan";
          $command['Prefix'] = 'libraries/shares';
          $result = $client->execute($command);
          $awsarray = array();

          print_r($result['Contents']); die;
          foreach ($result['Contents'] as $file) {
              //do something with $file['Key']
              $awsarray[] = $file['Key'];
          }*/


        echo json_encode($awsarray);
        //create json arry and passed
        //   echo json_encode($myArr);

    }

    public
    function SearchTree(Request $request)
    {
        //file paths
        //    $myArr = array("E:/SLIIT/2nd year/testfile.pdf", "E:/Apiit/file/cd/edit.pdf", "E:/SLIIT/file/cd/new/pro.pdf");


        $input = $request->all();

        $searchquery = $input[ 'searchString' ];

        if (strlen($searchquery) > 3) {
            $users = Auth::user();
            $allowedfolders = array();
            $allowed_boats = array();
            if ($users->hasRole('admin') || $users->hasRole('Admin')) {

                $is_admin = 1;
                $allowedfolders = DB::table('libraries_models')->pluck('name')->toArray();

                foreach ($allowedfolders as $allowedfolder) {

                    $boat_name = $allowedfolder;

                    // $boat_name = explode(" ", $boat_name);
                    //  $allowed_boats[] = $boat_name[ 0 ];
                    $allowed_boats[] = $boat_name;
                }

            } else {
                $is_admin = 0;
                // echo  Auth::id();
                $user = DB::table('users')->select('id', 'libraries')->where('id', Auth::id())->first();
                $boat = json_decode($user->libraries, true);


                if (is_array($boat)) {

                    $allowedfolders = DB::table('libraries_models')->whereIn('id', $boat)->pluck('name')->toArray();

                    foreach ($allowedfolders as $allowedfolder) {

                        $boat_name = $allowedfolder;

                        //  $boat_name = explode(" ", $boat_name);
                        // $allowed_boats[] = $boat_name[ 0 ];
                        $allowed_boats[] = $boat_name;
                    }

                } else {
                    $allowed_boats = array();
                }

            }

            $items = DB::table('documents_tree')->select('*')->where('location', 'LIKE',
                '%' . $searchquery . '%')->whereIn('type', $allowed_boats)->get()->toArray();

            echo json_encode($items);

        }
    }


    public
    function MoveFiles(Request $request)
    {

        $input = $request->all();

        $filename = $input[ 'filenametomove' ];
        $old_parent = $input[ 'old_parent' ];
        $new_parent = $input[ 'new_parent' ];
        if ($filename) {


            $explodes = explode("/", $filename);

            $type = $explodes[ 2 ];
            $file_name = end($explodes);
            $oldfilename = $old_parent . "/" . $file_name;
            $newfilename = $new_parent . "/" . $file_name;
            if ($old_parent == $new_parent) {

                echo 0;
            } else {

                DB::update('update documents_tree set location=?,location_new=?,type=?,updated_at=? where location = ?',
                    [

                        $newfilename,
                        $newfilename,
                        $type,
                        Carbon::now(),
                        $oldfilename
                    ]);
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;
                $s3 = Storage::disk('s3')->move($env.'/'.$oldfilename, $env.'/'.$newfilename);

                $name = Auth::user()->name;
                $log = $name . " Moved File " . $file_name . "  from :" . $old_parent . " to : " . $new_parent;
                \LogActivity::addToLog($log, $type = 'library');


            }


        }
    }

    public
    function DeleteFiles(Request $request)
    {
        $input = $request->all();

        if ($input) {

            if ($input[ 'filenametodel' ] != "") {
                $todel = $input[ 'filenametodel' ];
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;

                $file_id = $input[ 'node' ][ 'id' ];

                $ext = pathinfo($todel, PATHINFO_EXTENSION);
                if ( !$ext) {
                    DB::table('documents_tree')
                      ->where('location', 'LIKE', '%' . $todel . '%')
                      ->delete();


                    Storage::disk('s3')->deleteDirectory($env.'/'.$todel);

                    $name = Auth::user()->name;
                    $log = $name . " Deleted Directory :" . $todel;
                    \LogActivity::addToLog($log, $type = 'library');
                } else {

                    DB::table('documents_tree')
                      ->where('location', 'LIKE', '%' . $todel . '%')
                      ->delete();
                    Storage::disk('s3')->delete($env.'/'.$todel);

                    $name = Auth::user()->name;
                    $log = $name . " Deleted File :" . $todel;
                    \LogActivity::addToLog($log, $type = 'library');
                }


                //echo $todel;
                echo $file_id;
            }

        }

    }

    public
    function GetFiles(Request $request)
    {
        $input = $request->all();


        if ($input) {

            if ($input[ 'filenametoshow' ] != "") {

                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;

                $file = $input[ 'filenametoshow' ];
                $file = $env.'/'.$file;
                $toappend = "";
                $function = function ($image) {
                    return Storage::disk('s3')->temporaryUrl(
                        $image, Carbon::now()->addMinutes(2)
                    );
                };
                if (pathinfo($file, PATHINFO_EXTENSION)) {

                    $images[] = $file;

                } else {

                    $images = Storage::disk('s3')->allFiles($file);

                }


                $ims = array_map($function, $images);

                $i = 0;
                foreach ($ims as $im) {

                    $file1 = basename($images[ $i ]);
                    if (strpos($im, ".pdf") !== false) {


                        $pdf = asset("img/pdf.png");

                        $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

                        $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                    } elseif (strpos($im, ".xls") !== false || strpos($im, ".xlsx") !== false) {


                        $pdf = asset("img/xls.jpeg");

                        $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

                        $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                    } elseif (strpos($im, ".ppt") !== false || strpos($im, ".pptx") !== false) {


                        $pdf = asset("img/power.jpeg");

                        $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

                        $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                    } elseif (strpos($im, ".mp4") !== false || strpos($im, ".mov") !== false) {


                        $pdf = asset("img/mp4.jpeg");

                        $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

                        $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                    } elseif (strpos($im, ".jpg") !== false || strpos($im, ".JPG") !== false || strpos($im,
                            ".jpeg") !== false) {

                        $pdfimage = "<img src = '$im' width='250px' height='200px' style='padding:10px' />";

                        $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                    } elseif (strpos($im, ".doc") !== false || strpos($im, ".docx") !== false) {

                        $pdf = asset("img/docs.jpeg");

                        $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

                        $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                    } else {

                        $pdf = asset("img/default.jpeg");

                        $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

                        $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                    }

                    $i++;
                }

                return response()->json($toappend);

            }

        }

    }


    public
    function ShowFiles(Request $request)
    {
        $input = $request->all();


        if ($input) {

            if ($input[ 'filenametoshow' ] != "") {
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;

                $file = $input[ 'filenametoshow' ];
                $file = $env.'/'.$file;
                $toappend = "";
                $function = function ($image) {
                    return Storage::disk('s3')->temporaryUrl(
                        $image, Carbon::now()->addMinutes(2)
                    );
                };
                if (pathinfo($file, PATHINFO_EXTENSION)) {

                    $images[] = $file;

                } else {

                    $images = Storage::disk('s3')->allFiles($file);

                }


                $ims = array_map($function, $images);

                /*   $i = 0;
                   foreach ($ims as $im) {

                       $file1 = basename($images[ $i ]);
                       if (strpos($im, ".pdf") !== false) {


                           $pdf = asset("img/pdf.png");

                           $pdfimage = "<img src = '$pdf' width='250px' height='200px' style='padding:10px' />";

                           $toappend .= '<a href="' . $im . '" target="_blank">' . $pdfimage . '<span style="color: black;">' . $file1 . '</span></a><br>';
                       } else {

                           $toappend .= '<a href="' . $im . '" target="_blank"><img src = "' . $im . '" width="250px" style="padding:10px;" /><span style="color: black;">' . $file1 . '</span></a><br>';
                       }

                       $i++;
                   }*/

                return response()->json($ims);

            }

        }

    }

    public
    function CreateFolders(Request $request)
    {
        $input = $request->all();

        $parent_folder = $input[ 'parentfolder' ];
        $folder_name = $input[ 'folder_name' ];
        $folder_to_create = $parent_folder . "/" . $folder_name;
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        Storage::disk('s3')->makeDirectory($env.'/'.$folder_to_create);
        $explodes = explode('/', $folder_to_create);
        $type = $explodes[ 2 ];
        $db = [
            'location'      => $folder_to_create,
            'location_new'  => $folder_to_create,
            'file_size'     => '0',
            'last_modified' => date('Y-m-d H:i:s'),
            'type'          => $type,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];
        $insert = DB::table('documents_tree')->insertGetId($db);


        $users = DB::table('users')->pluck('id');
        foreach ($users as $userId) {
            Cache::forget('file_structure_cache_user_' . $userId);
        }

        $name = Auth::user()->name;
        $log = $name . " added new Folder :" . $folder_name . " in : " . $parent_folder;
        \LogActivity::addToLog($log, $type = 'library');

        echo 1;

    }


    public
    function UploadFiles(Request $request)
    {
        $input = $request->all();


        if ($input[ 'working_dir' ] != "") {

            $upload_to_directory = $input[ 'working_dir' ];
            $image = $input[ 'file' ];
            $parent_id = "#" . $input[ 'n_id' ];
            $fileInfo = $image->getClientOriginalName();
            $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
            $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
            $file_name = $filename . '.' . $extension;
            $fullfilename = $upload_to_directory . "/" . $file_name;
            $filesize = $request->file('file')->getSize();

            $explodes = explode('/', $upload_to_directory);
            $type = $explodes[ 2 ];
            if ($extension) {
                $organizationkey = Session::get('organization_key');
                $env = env('AWS_SERVER').'/'.$organizationkey;

                Storage::disk('s3')->put($env.'/'.$upload_to_directory . '/' . $file_name,
                    file_get_contents($image));
                $last_modified = date("Y-m-d H:i:s", filemtime($image));
                $db = [
                    'location'      => $fullfilename,
                    'location_new'  => $fullfilename,
                    'file_size'     => $filesize,
                    'last_modified' => $last_modified,
                    'type'          => $type,
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                ];
                $insert = DB::table('documents_tree')->insertGetId($db);

                $users = DB::table('users')->pluck('id');
                foreach ($users as $userId) {
                    Cache::forget('file_structure_cache_user_' . $userId);
                }

                $name = Auth::user()->name;
                $log = $name . " Uploaded new File " . $file_name . " in :" . $upload_to_directory;
                \LogActivity::addToLog($log, $type = 'library');
            }

            return response()->json([
                'success'       => 1,
                'parent_folder' => $upload_to_directory,
                'file_name'     => $file_name,
                'parent_id'     => $parent_id,
                'fullfilename'  => $fullfilename,
                'last_modified' => $last_modified
            ]);

        }
    }

    public
    function UpdateTabledocuments()
    {

        die;


        $allowed_boats = array();
        $allowedfolders = DB::table('libraries_models')->pluck('name')->toArray();

        foreach ($allowedfolders as $allowedfolder) {

            $boat_name = $allowedfolder;

            $boat_name = explode(" ", $boat_name);
            $allowed_boats[] = $boat_name[ 0 ];
        }
        print_r($allowed_boats);

        foreach ($allowed_boats as $allowed_boat) {


            $storage = Storage::disk('s3');
            $client = $storage->getAdapter()->getClient();
            $organizationkey = Session::get('organization_key');
            $env = env('AWS_SERVER').'/'.$organizationkey;
            $awsarray = array();
            $objects = $client->getPaginator('ListObjects',
                ['Bucket' => "tojerobucket1739249048", "Prefix" => "$env/libraries/shares/$allowed_boat"]);
            foreach ($objects as $listResponse) {
                // $items = $listResponse->search("Contents[?starts_with(Key,'path/to/folder/')]");

                $itemsarray = array();
                $items = @$listResponse->search("Contents[*]");
                if ($items != "") {
                    foreach ($items as $item) {
                        // echo $item['Key'] . PHP_EOL;

                        $namekey = $item[ 'Key' ];
                        $lastmodified = $item[ 'LastModified' ]->format(\DateTime::ISO8601);
                        $file_size = $item[ 'Size' ];

                        $location = rtrim($namekey, "/");;
                        $last_modified = date("Y-m-d H:i:s", strtotime($lastmodified));
                        $type = $allowed_boat;

                        if ($location != "") {

                            $db = [
                                'location'      => $location,
                                'location_new'  => $location,
                                'file_size'     => $file_size,
                                'last_modified' => $last_modified,
                                'type'          => $type,
                                'created_at'    => date('Y-m-d H:i:s'),
                                'updated_at'    => date('Y-m-d H:i:s'),
                            ];
                            $insert = DB::table('documents_tree')->insertGetId($db);
                        }

                        $awsarray[] = $itemsarray;
                    }
                }
            }

            // print_r($awsarray);
        }


    }

    public
    function Documentsdownload($encoded_string)
    {

        //  print_r($_GET['file_id']);

        $decoded = utf8_encode(base64_decode($encoded_string));


        $explodes = explode('/', $decoded);


        $ext = end($explodes);
        $extension = pathinfo($ext, PATHINFO_EXTENSION);
        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER').'/'.$organizationkey;
        if ($extension != "") {

            //  echo env('AWS_SERVER'); die;
            // echo $decoded; die;
            $images[] = $env.'/'.$decoded;
        } else {

            $images = Storage::disk('s3')->allFiles($env.'/'.$decoded);

        }
        $user = Auth::user();


        $function = function ($image) {
            return Storage::disk('s3')->temporaryUrl(
                $image, Carbon::now()->addMinutes(2)
            );
        };


        $ims = array_map($function, $images);

        //print_r($ims); die;

        $zip = new ZipArchive;

        $fileName = $ext . '.zip';
        //  echo $fileName;die;
        $s3 = Storage::disk('s3');
        $client = $s3->getDriver()->getAdapter()->getClient();
        // $filepath = env('AWS_SERVER') . '/parts/' . $id . '/*';
        if ($zip->open(public_path($fileName), ZipArchive::CREATE) === true) {

            foreach ($images as $image) {

                $ims = explode("/", $image);

                $imagename = end($ims);

                $filepath = $image;

                //$zip->addFromString($imagename, file_get_contents("s3://".$filepath));
                $zip->addFromString(Str::slug($imagename), Storage::disk('s3')->get($filepath));

                //$zip->addFile(Storage::disk('s3')->get($filepath), 200);
            }
            /* foreach ($objects as $object) {
                // $contents = file_get_contents("s3://{$bucket}/{$object}");
                 $zip->addEmptyDir($object);
             }*/

            $zip->close();

            // header('Content-disposition: attachment; filename='.$fileName.'.zip');

            header('Pragma: public');
            header('Expires: -1');
            header('Cache-Control: public, must-revalidate, post-check=0, pre-check=0');
            header('Content-Transfer-Encoding: binary');
            //  header("Content-Disposition: attachment; filename=$fileName");
            header("Content-Type: application/zip");
            header("Content-Length: " . filesize($fileName));
            header("Content-Description: File Transfer");

            header('Content-type: application/zip');

        }


        if (file_exists($fileName)) {


            $name = Auth::user()->name;
            $log = $name . " Downloaded File :" . $fileName;
            \LogActivity::addToLog($log, $type = 'library');

            return response()->download(public_path($fileName));

            // \File::delete(public_path($fileName));
            //  unlink(public_path($fileName));

        }

        return ['status' => 'file does not exist'];


    }

}
