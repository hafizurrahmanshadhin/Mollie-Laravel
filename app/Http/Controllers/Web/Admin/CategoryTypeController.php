<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enum\Status;
use App\Http\Controllers\Controller;
use App\Models\CategoryType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class CategoryTypeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = CategoryType::when($request->search['value'],function ($query,$value){
                $query->where('title','like',"%{$value}%");
            })->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    return $data->title;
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

                    // Check if the user has the 'edit storyboard' permission
                    $editButton = '<button onclick="showEditModal('.$data->id.',\'' . htmlspecialchars($data->title, ENT_QUOTES, 'UTF-8') . '\')" type="button" class="btn btn-success text-white" title="Edit">
                                              <i class="fa-solid fa-pen"></i>
                                          </button>';

                    // Check if the user has the 'delete storyboard' permission
                        $deleteButton = '<a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>';

                    // Combine the edit and delete buttons
                    $buttons = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">' . $editButton . $deleteButton . '</div>';

                    return $buttons;
                })

                ->rawColumns(['title','status', 'action'])
                ->make(true);
        }

        return view('backend.layout.category-type.index');
    }


    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|unique:category_types,title|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors(),'message'=>$validator->errors()->first()], 422);
            }

            CategoryType::create([
                'title'=>$request->title
            ]);

            return response()->json(['message' => 'Category type created successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }


    public function status($id)
    {
        try {
            $categoryType = CategoryType::find($id);
            if ($categoryType->status === Status::ACTIVE){
                $categoryType->update(['status' => Status::INACTIVE]);
            }else{
                $categoryType->update(['status' => Status::ACTIVE]);
            }
            return response()->json(['message' => 'Category type status changed successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }

    public function update(Request $request,$id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:255|unique:category_types,title,'.$id,
            ]);

            $categoryType = CategoryType::find($id);
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors(),'message'=>$validator->errors()->first()], 422);
            }

           $categoryType->update([
                'title'=>$request->title
            ]);

            return response()->json(['message' => 'Category type updated successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            CategoryType::find($id)?->delete();
            return response()->json(['message' => 'Category type deleted successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }
}
