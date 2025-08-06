<?php

namespace App\Http\Controllers\API;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryType;
use Illuminate\Http\Request;

class CategoryTypeController extends Controller
{
    public function index()
    {
        $categoryTypes = CategoryType::with(['categories'])->where('status',Status::ACTIVE)->get();
        if (count($categoryTypes) < 1){
            return Helper::jsonResponse(true,'Not found any category type.',200,[]);
        }
        return Helper::jsonResponse(true,'Category type fetch successfully.',200,$categoryTypes);
    }

    public function show(string $id){
        $categoryType = CategoryType::with(['categories'])->where('status',Status::ACTIVE)->findOrFail($id);
        if (empty($categoryType)){
            Helper::jsonErrorResponse('Not found category type.',404);
        }
        return Helper::jsonResponse(true,'Category type fetch successfully.',200,$categoryType);
    }
}
