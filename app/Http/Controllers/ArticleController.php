<?php

namespace App\Http\Controllers;

use App\Models\ArticleTojero;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:admin-dashboard', ['only' => ['index', 'store', 'edit', 'show','update','destroy','create']]);

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $categories = Category::orderBy('sort_order', 'ASC')->get();
        return view('article.index', ['articles' => ArticleTojero::orderBy('sort_order')->get(),'categories' => $categories]);

    }

    public function ArticlesSortData(Request $request)
    {

        if ($request->ajax()) {


            $allarticles = DB::table('article_tojero')
                            ->select('id','title','description','category_id','archive as archived','sort_order','created_at','updated_at')
                            ->where('category_id', $request->category_id)
                            ->orderBy('sort_order', 'ASC')->get();

            return response()->json($allarticles);
        }


    }

    public function ArticleSort(Request $request)
    {

        if ($request->ajax()) {

            $priorities = $request->all();
            $plog = "";

            foreach ($priorities[ 'article' ] as $priority) {


                $order_id = $priority[ 'article_id' ];
                $position = $priority[ 'priority' ];


                DB::update('update article_tojero set sort_order=?,updated_at=? where id = ?',
                    [

                        $position,
                        Carbon::now(),
                        $order_id
                    ]);


                $plog .= "Changed Priority of ORDER ID: " . $order_id . " TO " . $position . "<br/>";


                $name = Auth::user()->name;
                $log = $name . " Updated Articles Sort Order: <br />$plog";


            }
            \LogActivity::addToLog($log, 'article');

            //NotificationMessageCenter::adminNotification(Auth::id(), $order_id, 'priority');

            return response('Update Successfully.', 200);
        }


    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        return view('article.create')->with(compact(['categories']));;

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => ['required'],
           // 'url' => ['required', 'min:3', 'max:80', 'unique:articles,url'],
          //  'description' => ['required'],
            'content' => ['required'],
        ]);

        $article = new ArticleTojero();
        $article->title = $request->input('title');
      //  $article->url = $request->input('url');
        $article->description = $request->input('description');
        $article->content = $request->input('content');
        $article->category_id = $request->input('category_id');
        $article->save();

        return redirect()->route('article.index')->with(['success' => 'Article Created Succesfully.']);;

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ArticleTojero  $article
     * @return \Illuminate\Http\Response
     */
    public function show(ArticleTojero $article)
    {
        return view('article.show', ['article' => $article]);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ArticleTojero  $article
     * @return \Illuminate\Http\Response
     */
    public function edit(ArticleTojero $article)
    {

        $categories = Category::all();
        return view('article.edit', ['article' => $article,'categories' => $categories]);


    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ArticleTojero $article)
    {
        $article->update($request->all());

        return redirect()->route('article.index')->with(['success' => 'Article successfully updated.']);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function destroy(ArticleTojero $article)
    {
        try {
            $article->delete();
        } catch (\Exception $exception) {
            return redirect()->back()->withErrors(['An error occurred during the article deletion process.']);
        }

        return redirect()->route('article.index')->with(['success' => 'Article deleted successfully.']);;

    }

    public function ArchiveArticle(Request $request ,ArticleTojero $article)
    {


        try {


            $archivevalues = array(

                'archive' => $request->toarchive,
                'updated_at'  => Carbon::now()
            );

            $updatearticle = DB::table('article_tojero')->where('id', $request->article)->update($archivevalues);
            $article->update($request->all());
        } catch (\Exception $exception) {
            return redirect()->back()->withErrors(['An error occurred during the article archive process.']);
        }

        return redirect()->route('article.index')->with(['success' => 'Article Archived successfully.']);;

    }
}
