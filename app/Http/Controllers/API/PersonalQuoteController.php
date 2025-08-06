<?php

namespace App\Http\Controllers\API;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\PersonalQuote;
use App\Models\Quote;
use App\Models\Reminder;
use Illuminate\Http\Request;

class PersonalQuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quotes = PersonalQuote::where('user_id',auth()->id())->get();

        return Helper::jsonResponse(true,'Quote fetch successfully',200,$quotes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'quote'=>'required|string|max:2000',
            'quote_by'=>'nullable|string|max:200',
            'theme_id'=> 'nullable|int|exists:themes,id',
            'text_color' => ['nullable','regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/']
        ]);


        $personal_quote = PersonalQuote::create([
            'quote'=>$request->quote,
            'quote_by'=>$request->quote_by,
            'theme_id'=>$request->theme_id,
            'text_color'=>$request->text_color,
             'user_id' => auth('api')->id()
        ]);
        $personal_quote->load(['theme']);

        return Helper::jsonResponse(true,'Quote successfully created!',200,$personal_quote);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $quote = PersonalQuote::findOrFail($id);
        $quote = $quote->load(['theme']);
        if (empty($quote)){
            return Helper::jsonErrorResponse('Not found!.',404);
        }
        if ($quote->user_id !== auth('api')->id()){
            return  Helper::jsonErrorResponse('Unauthorized to access this quote.',401);
        }
        return Helper::jsonResponse(true,'Quote fetch successfully',200,$quote);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'quote'=>'required|string|max:2000',
            'quote_by'=>'nullable|string|max:200',
            'theme_id'=> 'nullable|int|exists:themes,id',
            'text_color' => ['nullable','regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/']
        ]);

        $personal_quote = PersonalQuote::findOrFail($id);
        if (empty($personal_quote)){
            return Helper::jsonErrorResponse('Not found!.',404);
        }
        if ($personal_quote->user_id !== auth('api')->id()){
            return  Helper::jsonErrorResponse('Unauthorized to access this quote.',401);
        }
        $personal_quote->update([
            'quote'=>$request->quote,
            'quote_by'=>$request->quote_by,
            'theme_id'=>$request->theme_id,
            'text_color'=>$request->text_color,
            'user_id' => auth('api')->id()
        ]);
        $personal_quote = $personal_quote->load(['theme']);

        return Helper::jsonResponse(true,'Quote successfully updated!',200,$personal_quote);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $quote = PersonalQuote::findOrFail($id);
        if (empty($quote)){
            return Helper::jsonErrorResponse('Not found!.',404);
        }
        if ((int)$quote->user_id !== (int)auth('api')->id()){
            return  Helper::jsonErrorResponse('Unauthorized to access this quote.',401);
        }
        $quote->delete();
        return Helper::jsonResponse(true,'Quote deleted successfully.',200);
    }
}
