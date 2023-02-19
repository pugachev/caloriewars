<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Calorie;

class CalorieController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $results = DB::table('calories')
             ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
             ->groupBy('calories.tgtdate')
             ->paginate(10);

        return view('calorie.index', compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $calorie=new Calorie();
        $calorie->tgtdate=date('Y-m-d',strtotime($request->tgtdate));
        $calorie->tgttimezone=$request->tgttimezone;
        $calorie->tgtitem=$request->tgtitem;
        $calorie->tgtcalorie=$request->tgtcalorie;

        $calorie->save();
        return redirect()->to('calorie')->with('message', 'データを保存しました');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($tgtdate)
    {
        $results = DB::table('calories')
             ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
             ->where('tgtdate',$tgtdate)
             ->paginate(10);

        return view('calorie.detail', compact('results'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $calorie= Calorie::find($request->updateId);
        $calorie->tgtdate=$request->tgtdate;
        $calorie->tgttimezone=$request->tgttimezone;
        $calorie->tgtitem=$request->tgtitem;
        $calorie->tgtcalorie=$request->tgtcalorie;

        $tmpdate = $calorie->tgtdate;

        $calorie->save();
        return redirect()->route('calorie.show', ['tgtdate' => $tmpdate])->with('message', 'データを更新しました');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $calorie= Calorie::find($request->deleteId);
        $tmpdate = $calorie->tgtdate;
        $calorie->delete();
        return redirect()->route('calorie.show', ['tgtdate' => $tmpdate])->with('message', 'データを更新しました');
    }

    public function search(Request $request) {

        $results="";
        $from="";
        $to="";
        $searchword="";

        //oldヘルパー用
        if(isset($request->searchword) && !empty($request->searchword)){
            $searchword=$request->searchword;
        }
        if(isset($request->from) && !empty($request->from)){
            $from=$request->from;
        }
        if(isset($request->to) && !empty($request->to)){
            $to=$request->to;
        }

        $preurl = explode("/", url()->previous());
        // echo end($preurl);
        if(end($preurl)=='calorie'){
            if(isset($request->searchword) && !empty($request->searchword)){
                $searchword=$request->searchword;
                if((isset($request->from) && !empty($request->from)) && (isset($request->to) && !empty($request->to))){
                    $results = DB::table('calories')
                    ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                    ->where('tgtitem',$request->searchword)
                    ->whereBetween('tgtdate',[$request->from,$request->to])
                    ->groupBy('calories.tgtdate')
                    ->paginate(10);
                }
                else if(isset($request->from) && !empty($request->from)){
                $results = DB::table('calories')
                    ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                    ->where([
                        'tgtdate','>=',$request->from,
                        'tgtitem','=',$request->searchword
                    ])
                    ->groupBy('calories.tgtdate')
                    ->paginate(10);
                }
                else if(isset($request->to) && !empty($request->to)){
                $results = DB::table('calories')
                    ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                    ->where([
                        'tgtdate','=<',$request->to,
                        'tgtitem','=',$request->searchword
                    ])
                    ->groupBy('calories.tgtdate')
                    ->paginate(10);
                }else{
                $results = DB::table('calories')
                    ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                    ->where('tgtitem',$request->searchword)
                    ->groupBy('calories.tgtdate')
                    ->paginate(10);
                }
            }else{
                if((isset($request->from) && !empty($request->from)) && (isset($request->to) && !empty($request->to))){
                    $results = DB::table('calories')
                        ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                        ->whereBetween('tgtdate',[$request->from,$request->to])
                        ->groupBy('calories.tgtdate')
                        ->paginate(10);
                }
                else if(isset($request->from) && !empty($request->from)){
                    $results = DB::table('calories')
                        ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                        ->where('tgtdate','>=',$request->from)
                        ->groupBy('calories.tgtdate')
                        ->paginate(10);
                }
                else if(isset($request->to) && !empty($request->to)){
                    $results = DB::table('calories')
                        ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                        ->where('tgtdate','=<',$request->from)
                        ->groupBy('calories.tgtdate')
                        ->paginate(10);
                }else{
                    $results = DB::table('calories')
                    ->select('calories.tgtdate as tgtdate', DB::raw("sum(calories.tgtcalorie) as sumcolorie"))
                    ->groupBy('calories.tgtdate')
                    ->paginate(10);
                }
            }
            echo 'clorie   '.end($preurl);
            return view('calorie.index', compact('results','from','to','searchword'));
        }else{
            if(isset($request->searchword) && !empty($request->searchword)){
                $searchword=$request->searchword;
                if((isset($request->from) && !empty($request->from)) && (isset($request->to) && !empty($request->to))){
                    $results = DB::table('calories')
                        ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                        ->where('tgtitem',$request->searchword)
                        ->whereBetween('tgtdate',[$request->from,$request->to])
                        ->paginate(10);
                }
                else if(isset($request->from) && !empty($request->from)){
                $results = DB::table('calories')
                    ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                    ->where([
                        'tgtdate','>=',$request->from,
                        'tgtitem','=',$request->searchword
                    ])
                    ->paginate(10);
                }
                else if(isset($request->to) && !empty($request->to)){
                $results = DB::table('calories')
                    ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                    ->where([
                        'tgtdate','=<',$request->to,
                        'tgtitem','=',$request->searchword
                    ])
                    ->paginate(10);
                }else{
                $results = DB::table('calories')
                    ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                    ->where('tgtitem',$request->searchword)
                    ->paginate(10);
                }
            }else{
                if((isset($request->from) && !empty($request->from)) && (isset($request->to) && !empty($request->to))){
                    $results = DB::table('calories')
                        ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                        ->whereBetween('tgtdate',[$request->from,$request->to])
                        ->paginate(10);
                }
                else if(isset($request->from) && !empty($request->from)){
                    $results = DB::table('calories')
                        ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                        ->where('tgtdate','>=',$request->from)
                        ->paginate(10);
                }
                else if(isset($request->to) && !empty($request->to)){
                    $results = DB::table('calories')
                        ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                        ->where('tgtdate','=<',$request->from)
                        ->paginate(10);
                }else{
                    $results = DB::table('calories')
                    ->select('id','tgtdate','tgttimezone','tgtitem','tgtcalorie')
                    ->paginate(10);
                }
            }
            echo 'calorie.search   '.end($preurl);
            return view('calorie.detail', compact('results','from','to','searchword'));
        }
    }
}
