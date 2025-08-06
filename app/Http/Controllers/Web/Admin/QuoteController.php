<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enum\Status;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryType;
use App\Models\Quote;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Yajra\DataTables\Facades\DataTables;

class QuoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Quote::with(['category'])->when($request->search['value'],function ($query,$value){
                $query->where('quote','like',"%{$value}%")->orWhere('quote_by','like',"%{$value}%");
            })->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('quote', function ($data) {
                    return strlen($data->quote) > 50 ? substr($data->quote, 0, 50) . '...' : $data->quote;
                })
                ->addColumn('quote_by', function ($data) {
                    return '<span class="btn btn-sm btn-primary">'.$data->quote_by.'</span>';
                })
                ->addColumn('category', function ($data) {
                    return $data->category->title;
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
                    $editButton = '<a href="'.route('admin.quote.edit',$data->id).'" class="btn btn-success text-white" title="Edit">
                                              <i class="fa-solid fa-pen"></i>
                                          </a>';
                    $deleteButton = '<a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>';

                    // Combine the edit and delete buttons
                    $buttons = '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">' . $editButton . $deleteButton . '</div>';

                    return $buttons;
                })

                ->rawColumns(['quote','quote_by','status','category','action'])
                ->make();
        }

        return view('backend.layout.quote.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categoryTypes = CategoryType::all();
        return view('backend.layout.quote.create', compact('categoryTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'quote_by' => 'nullable|string|max:100',
            'quote' => 'required|string',
            'category' => 'required|exists:categories,id',
        ]);


        Quote::create([
            'quote_by' => $request->quote_by,
            'quote' => $request->quote,
            'category_id' => $request->category,
        ]);

        return redirect()->route('admin.quote.index')->with('t-success', 'Quote created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $quote = Quote::with(['category.categoryType'])->findOrFail($id);
        if (empty($quote)){
            throw new NotFoundHttpException('Quote not found.');
        }
        $categoryTypes = CategoryType::all();
        return view('backend.layout.quote.update', compact('quote','categoryTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'quote_by' => 'nullable|string|max:100',
            'quote' => 'required|string',
            'category' => 'required|exists:categories,id',
        ]);

        $quote = Quote::findOrFail($id);
        if (empty($quote)){
            throw new NotFoundHttpException('Quote not found');
        }

        $quote->update([
            'quote_by' => $request->quote_by,
            'quote' => $request->quote,
            'category_id' => $request->category,
        ]);

        return redirect()->route('admin.quote.index')->with('t-success', 'Quote updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $quote = Quote::findOrFail($id);
            if (empty($quote)){
                return response()->json(['message' => 'Quote not found.'], 404);
            }
            $quote->delete();
            return response()->json(['message' => 'Quote deleted successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }

    public function status($id)
    {
        try {
            $quote = Quote::find($id);
            if ($quote->status === Status::ACTIVE){
                $quote->update(['status' => Status::INACTIVE]);
            }else{
                $quote->update(['status' => Status::ACTIVE]);
            }
            return response()->json(['message' => 'quote status changed successfully.'], 200);
        }catch (\Exception $exception){
            return response()->json(['message'=>$exception->getMessage()], 500);
        }
    }

    public function category($id)
    {
        $categories = Category::where('category_type_id', $id)->get();
        return json_encode($categories);
    }
}
