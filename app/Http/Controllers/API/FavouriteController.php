<?php

namespace App\Http\Controllers\API;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function index()
    {
        $quotes = auth()->user()->quotes()->withCount(['favorites as is_favorite' => function ($query) {
            return $query->where('user_id', auth()->id());
        }])->get();
        if (count($quotes) < 1){
            return Helper::jsonResponse(true,'Not found any favourite quote.',200,[]);
        }
        return Helper::jsonResponse(true,'Favourite quote fetch successfully.',200,$quotes);
    }

    public function store(Request $request){
        $request->validate([
            'quote_id' => 'required|integer|exists:quotes,id',
        ]);

        //check already added
        if (!empty($request->user()->quotes()->where('quotes.id', $request->quote_id)->first())){
            return Helper::jsonErrorResponse('Quote already added.',422);
        }

        $quote = Quote::find($request->quote_id);
        auth()->user()->quotes()->attach($quote);
        $quote->is_favorite = true;
        return Helper::jsonResponse(true,'Favourite quote added successfully.',200,$quote);
    }

    public function remove(Request $request){
        $request->validate([
            'quote_id' => 'required|integer|exists:quotes,id',
        ]);

        //check added
        if (!empty($request->user()->quotes()->where('quotes.id', $request->quote_id)->first())){
            $quote = Quote::find($request->quote_id);
            auth()->user()->quotes()->detach($quote);
            $quote->is_favorite = false;
            return Helper::jsonResponse(true,'Favourite quote removed successfully.',200,$quote);
        }else{
            return Helper::jsonErrorResponse('This quote not assign for you.',422);
        }
    }
}
