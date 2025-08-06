<?php

namespace App\Http\Controllers\API;

use App\Enum\Status;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('status',Status::ACTIVE)->get();
        if (count($categories) < 1){
            return Helper::jsonResponse(true,'Not found any category.',200,[]);
        }
        return Helper::jsonResponse(true,'Category fetch successfully.',200,$categories);
    }

    public function show(string $id){
        $category = Category::where('status',Status::ACTIVE)->findOrFail($id);
        if (empty($category)){
            Helper::jsonErrorResponse('Not found category.',404);
        }
        return Helper::jsonResponse(true,'Category fetch successfully.',200,$category);
    }
}
