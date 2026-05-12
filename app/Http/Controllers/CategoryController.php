<?php

namespace App\Http\Controllers;

//use App\Models\Article;
use App\Models\ArticleTojero;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{


    function __construct()
    {
        $this->middleware('permission:user-guide', ['only' => ['TreeCategory']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['index', 'store', 'edit', 'show','update','manageCategory']]);

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function manageCategory()
    {

        $article_idtoshow = @$_GET['view'];
        $article_idtoshow = $article_idtoshow > 0 ? $article_idtoshow : 0;
        $categories = Category::where('parent_id', '=', 0)->orderBy('sort_order', 'ASC')->get();
       // $allCategories = Category::pluck('name', 'id')->orderBy('sort_order', 'ASC')->all();

        return view('userguide/categoryTreeview', compact('categories','article_idtoshow'));
    }

    public function TreeCategory()
    {
        $article_idtoshow = @$_GET['view'];
        $article_idtoshow = $article_idtoshow > 0 ? $article_idtoshow : 0;
        $roleid = Auth::user()->roles()->pluck('id')->first();
        $categories = Category::where('parent_id', '=', 0)->where('roles','like','%'.$roleid.'%')->orderBy('sort_order', 'ASC')->get();
       // $allCategories = Category::pluck('name', 'id')->orderBy('sort_order', 'ASC')->all();

        return view('userguide/categoryTreeview', compact('categories','article_idtoshow'));
    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function addCategory(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
        ]);
        $input = $request->all();
        $input[ 'parent_id' ] = empty($input[ 'parent_id' ]) ? 0 : $input[ 'parent_id' ];

        Category::create($input);

        return back()->with('success', 'New Category added successfully.');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$categories = Category::all();

        $categories = Category::where('parent_id', '=', 0)->orderBy('sort_order', 'ASC')->get();

        return view('userguide.index')->with(compact(['categories']));

        /* $categories = Category::where('parent_id', '=', 0)->get();
         $allCategories = Category::pluck('title','id')->all();
         return view('userguide/categoryTreeview',compact('categories','allCategories'));*/
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        $roles = Role::pluck('name', 'id')->all();


        return view('userguide.create')->with(compact(['categories', 'roles']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $category = new Category;
        $category->name = $request->name;
        $category->roles = json_encode($request->role);
        $category->parent_id = $request->parent_category ? $request->parent_category : 0;

        if ($category->save()) {
            return redirect()->route('categories.index')->with(['success' => 'Category added successfully.']);
        }

        return redirect()->back()->with(['fail' => 'Unable to add category.']);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {


        $parent_id = $category->parent_id;
        $categoryroles = json_decode($category->roles);

        $categories = Category::all();
        $roles = Role::pluck('name', 'id')->all();

        return view('userguide.edit')->with(compact(['category', 'categories', 'roles', 'parent_id', 'categoryroles']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {

        $category->name = $request->name;
        $category->parent_id = $request->parent_category ? $request->parent_category : 0;
        if(@$request->role != "") {
            $category->roles = json_encode($request->role);
        }
        if ($category->save()) {
            return redirect()->route('categories.index')->with(['success' => 'Category successfully updated.']);
        }

        return redirect()->back()->with(['fail' => 'Unable to update category.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        if ($category->delete()) {
            return redirect()->back()->with(['success' => 'Category successfully deleted.']);
        }

        return redirect()->back()->with(['fail' => 'Unable to delete category.']);
    }

    public function getArticle(Request $request)
    {
        if($request->ajax()) {
            $article = ArticleTojero::where('id', $request->article_id)->get()->first();
            // Generate the HTML content to append
            $toappend = "<span style='float: right;'><a href='".url('/export-article/'.$article->id)."' target='_blank' class='btn green-btn'>Export to PDF</a></span>
                     <h1>$article->title</h1><br />".$article->content;

            return response()->json($toappend);
        }

    }

    public function SaveNested(Request $request)
    {
        \DB::beginTransaction();

        try {

            $json = $request->nested_category_array;

            if (!$json) {
                throw new \Exception('Invalid data received');
            }

            $decoded_json = json_decode($json, true);

            if (!is_array($decoded_json)) {
                throw new \Exception('Invalid JSON structure');
            }

            $simplified_list = [];
            $this->recur1($decoded_json, $simplified_list);

            foreach ($simplified_list as $v) {

                $category = Category::find($v['category_id']);

                if (!$category) {
                    throw new \Exception("Category not found: " . $v['category_id']);
                }

                $category->update([
                    "parent_id" => $v['parent_id'],
                    "sort_order" => $v['sort_order'],
                ]);
            }

            DB::commit();

            return redirect(route('categories.index'))
                ->with('success', "All Categories updated.");

        } catch (\Exception $e) {

            DB::rollBack();

            // 👇 IMPORTANT: log error for debugging
            \Log::error('SaveNested Error: ' . $e->getMessage());

            return redirect(route('categories.index'))
                ->with('error', "Something went wrong while updating...");
        }
    }

    public function recur1($nested_array = [], &$simplified_list = [])
    {
        foreach ($nested_array as $k => $v) {

            $simplified_list[] = [
                "category_id" => $v['id'],
                "parent_id" => 0,
                "sort_order" => $k + 1
            ];

            if (!empty($v["children"])) {
                $this->recur2($v['children'], $simplified_list, $v['id']);
            }
        }
    }

    public function recur2($sub_nested_array = [], &$simplified_list = [], $parent_id = null)
    {
        foreach ($sub_nested_array as $k => $v) {

            $simplified_list[] = [
                "category_id" => $v['id'],
                "parent_id" => $parent_id,
                "sort_order" => $k + 1
            ];

            if (!empty($v["children"])) {
                $this->recur2($v['children'], $simplified_list, $v['id']);
            }
        }
    }
    public function exportPdf(Request $request)
    {
        // Get the article using its ID from the request
        $article = ArticleTojero::where('id', $request->article_id)->first();

        if (!$article) {
            return response()->json(['error' => 'Article not found'], 404);
        }

        // Replace image paths dynamically within the content
        $content = $article->content;
// Replace all image src with Base64 format
        preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches);
        foreach ($matches[1] as $imageUrl) {
            // Check if the image is from the 'uploads' directory
            if (strpos($imageUrl, '/images/') !== false) {
                // Get the path to the image
                $imagePath = storage_path('storage/uploads/' . basename(parse_url($imageUrl, PHP_URL_PATH)));

                $imageName = basename(parse_url($imageUrl, PHP_URL_PATH));
                // Ensure the image file exists before proceeding
                /*if (($imageName)) {
                    // Convert image to Base64
                    $base64Image = 'data:image/png;base64,' . base64_encode(file_get_contents(storage_path('app/uploads/'.$imageName)));

                    // Replace the image URL in the content with the Base64 image data
                    $content = str_replace($imageUrl, $base64Image, $content);
                }*/

                if ($imageName) {
                    $storageImagePath = storage_path('app/uploads/' . $imageName);
                    $publicImagePath = public_path('images/'.$imageName);

                    if (file_exists($storageImagePath)) {
                        // Convert image to Base64 from storage
                        $base64Image = 'data:image/png;base64,' . base64_encode(file_get_contents($storageImagePath));
                    } elseif (file_exists($publicImagePath)) {
                        // Convert image to Base64 from public
                        $base64Image = 'data:image/png;base64,' . base64_encode(file_get_contents($publicImagePath));
                    } else {
                        $base64Image = null;
                    }

                    // Replace image URL with Base64 if available
                    if ($base64Image) {
                        $content = str_replace($imageUrl, $base64Image, $content);
                    }
                }

            }
        }


        $title = $article->title;
        //$content = str_replace('class="box">', 'class="box break-after"', $content);

        $pdf = Pdf::loadView('userguide.articlepdf', compact('content','title'))->setPaper('A4', 'landscape');
        // Load the updated content into the PDF
          //$pdf = PDF::loadHTML($content)->setPaper('A4', 'landscape');
        // Set options if you need to customize the PDF, like enabling external images
        $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isPhpEnabled' => true]);

        // Stream the PDF to the browser
      //   return $pdf->stream('article.pdf');

        // Return the PDF as a download or stream it to the browser
        return $pdf->download('article_'.$request->article_id.'.pdf');

    }

}
