<?php

namespace App\Http\Controllers\API;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index(Request $request)
    {
        $themes = Theme::when($request->search,function ($query,$value){
            $query->where('title','like',"%{$value}%");
        })->when($request->is_premuim,function ($query,$value){
              $query->where('is_premium',$value);
        })->when($request->type,function ($query,$value){
            $query->where('type',$value);
        })->where('status',Status::ACTIVE);
        if ($request->has('per_page') && $request->per_page > 0){
            $themes = $themes->paginate($request->per_page);
        }else{
            $themes = $themes->paginate(20);
        }
        if (count($themes) < 1){
            return Helper::jsonResponse(true,'Not found any theme.',200,[]);
        }
        return Helper::jsonResponse(true,'Themes fetch successfully.',200,$themes,true);
    }

    public function show(string $id){
        $theme = Theme::where('status',Status::ACTIVE)->findOrFail($id);
        if (empty($theme)){
            Helper::jsonErrorResponse('Not found theme.',404);
        }
        if ($theme->is_premium){
            return Helper::jsonErrorResponse('This theme is premium and not allowed.',400);
        }
        return Helper::jsonResponse(true,'Theme fetch successfully.',200,$theme);
    }
}
