<?php

namespace App\Http\Controllers\API;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Reminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $reminders = Reminder::where('user_id',auth('api')->id())->latest()->get();

       return Helper::jsonResponse(true,'Reminders fetch successfully',200,$reminders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string',
            'how_many'=>'required|integer|min:1|max:3',
            'start_time'=>'required|date_format:H:i',
            'end_time'=>'required|date_format:H:i|after:start_time',
        ]);


        $reminder = Reminder::create([
            'name' => $request->name,
            'how_many'=>$request->how_many,
            'start_time'=>$request->start_time,
            'end_time'=>$request->end_time,
            'user_id'=>auth('api')->id(),
            'status'=>Status::INACTIVE,
        ]);


        return Helper::jsonResponse(true,'Reminder created!',200,$reminder);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $reminder = Reminder::findOrFail($id);
        if (empty($reminder)){
            return Helper::jsonErrorResponse('Not found!.',404);
        }
        if ($reminder->user_id !== auth('api')->id()){
            return  Helper::jsonErrorResponse('Unauthorized to access this reminder.',401);
        }
        return Helper::jsonResponse(true,'Reminder fetch successfully',200,$reminder);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'nullable|string',
            'how_many'=>'required|integer|min:1|max:3',
            'start_time'=>'required|date_format:H:i',
            'end_time'=>'required|date_format:H:i|after:start_time',
        ]);

        $reminder = Reminder::findOrFail($id);
        if (empty($reminder)){
            return Helper::jsonErrorResponse('Not found!.',404);
        }
        if ($reminder->user_id !== auth('api')->id()){
            return  Helper::jsonErrorResponse('Unauthorized to access this reminder.',401);
        }
        $reminder->update([
            'name' => $request->name,
            'how_many'=>$request->how_many,
            'start_time'=>$request->start_time,
            'end_time'=>$request->end_time
        ]);

        return Helper::jsonResponse(true,'Reminder updated!',200,$reminder);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reminder = Reminder::findOrFail($id);
        if (empty($reminder)){
            return Helper::jsonErrorResponse('Not found!.',404);
        }
        if ($reminder->user_id !== auth('api')->id()){
            return  Helper::jsonErrorResponse('Unauthorized to access this reminder.',401);
        }
        $reminder->delete();
        return Helper::jsonResponse(true,'Reminder deleted successfully.',200);
    }

    public function status(string $id)
    {
        $reminder = Reminder::findOrFail($id);
        if (empty($reminder)){
            return Helper::jsonErrorResponse('Not found!.',404);
        }
        if ($reminder->user_id !== auth('api')->id()){
            return  Helper::jsonErrorResponse('Unauthorized to access this reminder.',401);
        }
        if ($reminder->status === Status::ACTIVE){
            $reminder->update(['status' => Status::INACTIVE]);
        }else{
            $reminder->update(['status' => Status::ACTIVE]);
        }
        return Helper::jsonResponse(true,'Reminder status changed successfully.',200,$reminder);
    }
}
