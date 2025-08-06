<?php

namespace App\Http\Controllers\API;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryType;
use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        if ($request->categories){
            $categories = Category::whereIn('id',explode(',',$request->categories))->get();
            if ($categories->contains('is_premium', true)) {
                return Helper::jsonErrorResponse('One or more selected categories are premium and cannot be processed.',400);
            }
        }

        $quotes = Quote::when(!auth('api')->user()->is_premium,function ($query){
            $query->whereHas('category',function ($query){
                    $query->where('is_premium', false);
            });
        })->when($request->categories,function ($query,$values){
            $query->whereIn('category_id',explode(',',$values));
        })->where('status',Status::ACTIVE)->withCount(['favorites as is_favorite' => function ($query) {
            return $query->where('user_id', auth()->id());
        }]);
        if ($request->has('per_page') && $request->per_page > 0){
            $quotes = $quotes->paginate($request->per_page);
        }else{
            $quotes = $quotes->paginate(20);
        }
        if (count($quotes) < 1){
            return Helper::jsonResponse(true,'Not found any quote.',200,[]);
        }
        return Helper::jsonResponse(true,'Quote fetch successfully.',200,$quotes,true);
    }

    public function show(string $id){
        $quote = Quote::with('category')->where('status',Status::ACTIVE)->withCount(['favorites as is_favorite' => function ($query) {
            return $query->where('user_id', auth()->id());
        }])->findOrFail($id);
        if ($quote->category->is_premium){
            return Helper::jsonErrorResponse('This category is premium and not allowed.',400);
        }
        if (empty($quote)){
            Helper::jsonErrorResponse('Not found quote.',404);
        }
        return Helper::jsonResponse(true,'Quote fetch successfully.',200,$quote);
    }
}
