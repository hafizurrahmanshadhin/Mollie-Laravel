<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Category::with(['categoryType'])->when($request->search['value'],function ($query,$value){
                $query->where('title','like',"%{$value}%");
            })->latest();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    return $data->title;
                })
                ->addColumn('icon', function ($data) {
                    return '<img with="30" height="30" src="' . asset($data->icon) . '" class="icon" alt="icon">';
                })
                ->addColumn('category_type', function ($data) {
                    return $data->categoryType->title;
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
                    $editButton = '<a href="'.route('admin.category.edit',$data->id).'" class="btn btn-success text-white" title="Edit">
                                              <i class="fa-solid fa-pen"></i>
                                          </a>';
                    $deleteButton = '<a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>';

                    // Combine the edit and delete buttons
                    $buttons = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">' . $editButton . $deleteButton . '</div>';

                    return $buttons;
                })

                ->rawColumns(['title','icon','status','category_type','is_premium','action'])
                ->make();
        }

        return view('backend.layout.category.index');
    }

    public function create()
    {
        $categoryTypes = CategoryType::all();
        return view('backend.layout.category.create',compact('categoryTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:categories,title|max:255',
            'icon' => 'required|image|mimes:jpg,jpeg,png,gif,ico',
            'is_premium' => 'required|in:0,1',
            'category_type' => 'required|exists:category_types,id',
        ]);

        if ($request->hasFile('icon')) {
         $icon_path = Helper::fileUpload($request->file('icon'),'category/icon',\Str::uuid().'_'.time());
        }else{
            $icon_path = '/category/icon/default.png';
        }

        Category::create([
            'title' => $request->title,
            'icon' => $icon_path,
            'is_premium' => $request->is_premium,
            'category_type_id' => $request->category_type,
        ]);

        return redirect()->route('admin.category.index')->with('t-success','Category created successfully.');
    }


    public function status($id)
    {
        try {
            $category = Category::find($id);
            if ($category->status === Status::ACTIVE){
                $category->update(['status' => Status::INACTIVE]);
            }else{
                $category->update(['status' => Status::ACTIVE]);
            }
            return response()->json(['message' => 'Category status changed successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }


    public function edit($id)
    {
        $category = Category::with('categoryType')->findOrFail($id);
        if(empty($category)){
            throw new NotFoundHttpException('Category not found');
        }
        $categoryTypes = CategoryType::all();
        return view('backend.layout.category.update',compact('category','categoryTypes'));
    }
    public function update(Request $request,$id)
    {

        $request->validate([
            'title' => 'required|string|max:255|unique:categories,title,'.$id,
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,gif,ico',
            'is_premium' => 'required|in:0,1',
            'category_type' => 'required|exists:category_types,id',
        ]);

        $category = Category::findOrFail($id);
        if (empty($category)){
            throw new NotFoundHttpException('Category not found');
        }
        if ($request->hasFile('icon')) {
            //delete icon
            Helper::fileDelete(public_path($category->icon));
            //store image
            $icon_path = Helper::fileUpload($request->file('icon'),'category/icon',\Str::uuid().'_'.time());
        }else{
            $icon_path = $category->icon;
        }

        $category->update([
            'title' => $request->title,
            'icon' => $icon_path,
            'is_premium' => $request->is_premium,
            'category_type_id' => $request->category_type,
        ]);

        return redirect()->route('admin.category.index')->with('t-success','Category updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $category = Category::find($id);
            Helper::fileDelete(public_path($category->icon));
            $category->delete();
            return response()->json(['message' => 'Category deleted successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }
}
