<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Yajra\DataTables\Facades\DataTables;

class ThemeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Theme::when($request->search['value'],function ($query,$value){
                $query->where('title','like',"%{$value}%");
            })->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    return $data->title;
                })
                ->addColumn('type', function ($data) {
                    return $data->type;
                })
                ->addColumn('image_or_video', function ($data) {
                    if($data->type === 'video'){
                        return  '<video width="300px" src="'.asset($data->video).'" height="100px" controls>';
                    }
                    return '<img with="50" height="100" src="' . asset($data->image) . '" class="icon" alt="icon">';
                })
                ->addColumn('is_premium', function ($data) {
                    $isPremium = $data->is_premium ? 'Yes': 'No';
                    $premiumClass = $isPremium == 'Yes' ? 'btn-primary' : 'btn-success';
                    return '<span class="btn btn-sm '.$premiumClass.'">'.$isPremium.'</span>';
                })
                ->addColumn('status', function ($data) {
                    // Initialize $status with the default value
                    $status = 'N/A';
                    // Check if the user has the 'status storyboard' permission
                    $status = '<div class="switch">';
                    $status .= '<input onclick="statusChange(' . $data->id . ')" type="checkbox" ' . ($data->status == "active" ? 'checked' : '') . ' class="" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status">';
                    $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label>';
                    $status .= '</div>';
                    return $status;
                })
                ->addColumn('action', function ($data) {
                    $editButton = '';
                    $deleteButton = '';
                    $editButton = '<a href="'.route('admin.theme.edit',$data->id).'" class="btn btn-success text-white" title="Edit">
                                              <i class="fa-solid fa-pen"></i>
                                          </a>';
                    $deleteButton = '<a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>';

                    // Combine the edit and delete buttons
                    $buttons = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">' . $editButton . $deleteButton . '</div>';

                    return $buttons;
                })

                ->rawColumns(['title','type','image_or_video','status','is_premium','action'])
                ->make();
        }

        return view('backend.layout.theme.index');
    }

    public function create()
    {
        return view('backend.layout.theme.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:categories,title|max:255',
            'type' => 'required|in:image,video',
            'image'=> 'nullable|required_if:type,image|image|mimes:jpeg,png,jpg,gif,svg,ico|max:2048',
            'video' => 'nullable|required_if:type,video|file|mimes:mp4,avi,mov,wmv,mpeg,webm,ogg,ogx,oga,ogv|max:102400',
            'is_premium' => 'required|in:0,1',
        ]);

        if ($request->type === 'video' && $request->hasFile('video')) {
            $source_path = Helper::fileUpload($request->file('video'),'theme/video',\Str::uuid().'_'.time());
        }elseif ($request->type === 'image' && $request->hasFile('image')) {
            $source_path = Helper::fileUpload($request->file('image'),'theme/image',\Str::uuid().'_'.time());
        }else{
            $source_path = '/theme/image/default.png';
        }

        Theme::create([
            'title' => $request->title,
            'type' => $request->type,
            'is_premium' => $request->is_premium,
            'image' => $request->type === 'image' ? $source_path : null,
            'video' => $request->type === 'video' ? $source_path : null,
        ]);

        return redirect()->route('admin.theme.index')->with('t-success','Theme created successfully.');
    }


    public function status($id)
    {
        try {
            $theme = Theme::find($id);
            if ($theme->status === Status::ACTIVE){
                $theme->update(['status' => Status::INACTIVE]);
            }else{
                $theme->update(['status' => Status::ACTIVE]);
            }
            return response()->json(['message' => 'Theme status changed successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }


    public function edit($id)
    {
        $theme = Theme::findOrFail($id);
        if(empty($theme)){
            throw new NotFoundHttpException('Theme not found');
        }
        return view('backend.layout.theme.update',compact('theme'));
    }
    public function update(Request $request,$id)
    {
        $request->validate([
            'title' => 'required|string|unique:categories,title|max:255',
            'type' => 'required|in:image,video',
            'image'=> 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico|max:2048',
            'video' => 'nullable|file|mimes:mp4,avi,mov,wmv,mpeg,webm,ogg,ogx,oga,ogv|max:102400',
            'is_premium' => 'required|in:0,1',
        ]);

        $theme = Theme::findOrFail($id);
        if (empty($theme)){
            throw new NotFoundHttpException('theme not found');
        }

        //check if has any file delete old file.
        if ($request->hasFile('image') || $request->hasFile('video')) {
            if ($theme->type === 'image'){
                Helper::fileDelete(public_path($theme->image));
            }else{
                Helper::fileDelete(public_path($theme->video));
            }
        }

        //store source file
        if ($request->type === 'video' && $request->hasFile('video')) {
            $source_path = Helper::fileUpload($request->file('video'),'theme/video',\Str::uuid().'_'.time());
        }elseif ($request->type === 'image' && $request->hasFile('image')) {
            $source_path = Helper::fileUpload($request->file('image'),'theme/image',\Str::uuid().'_'.time());
        }else{
            $source_path = $theme->type === 'image' ? $theme->image : $theme->video;
        }


        $theme->update([
            'title' => $request->title,
            'type' => $request->type,
            'is_premium' => $request->is_premium,
            'image' => $request->type === 'image' ? $source_path : null,
            'video' => $request->type === 'video' ? $source_path : null,
        ]);

        return redirect()->route('admin.theme.index')->with('t-success','Theme updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $theme = Theme::find($id);
            Helper::fileDelete(public_path($theme->type === 'image' ? $theme->image : $theme->video));
            $theme->delete();
            return response()->json(['message' => 'Theme deleted successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }
}
