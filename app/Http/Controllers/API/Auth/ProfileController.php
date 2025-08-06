<?php

namespace App\Http\Controllers\API\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\EditProfileRequest;
use Hash;

class ProfileController extends Controller
{
  public function destroy(){
      auth('api')->user()->forceDelete();
      return Helper::jsonResponse(true,'User delete successfully',200);
  }

  public function details()
  {
      return Helper::jsonResponse(true,'User details fetched successfully',200,auth()->user());
  }

  public function update(EditProfileRequest $request)
  {
      $validated = $request->validated();
      $user = auth('api')->user();
      if (!empty($validated['current_password']) && !Hash::check($validated['current_password'], $user->password)) {
          return Helper::jsonErrorResponse('Current password is incorrect',401,['current_password'=>['Current password is incorrect']]);
      }
      $user->name = $validated['name'];
      if (!empty($validated['current_password']) && !empty($validated['new_password'])) {
          $user->password = bcrypt($validated['new_password']);
      }
      $user->save();
      return Helper::jsonResponse(true,'Profile updated successfully',200);
  }
}
