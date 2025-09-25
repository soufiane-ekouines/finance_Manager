<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountSettingsAccount extends Controller
{
  public function index()
  {
    return view('content.pages.pages-account-settings-account');
  }

  public function update(Request $request)
  {
    // dd($request->all());
    $request->validate([
      'first_name' => 'required|string|max:255',
      'last_name' => 'required|string|max:255',
      'email' => 'required|string|email|max:255|unique:users,email,' . (auth()->user() ? auth()->user()->id : ''),
      'organization' => 'nullable|string|max:255',
      'phone_number' => 'nullable|string|max:20',
      'address' => 'nullable|string|max:255',
      'zip_code' => 'nullable|string|max:20',
      'state' => 'nullable|string|max:255',
      'country' => 'nullable|string|max:255',
      'timezone' => 'nullable|string|max:255',
      'language' => 'nullable|string|max:255',
      'currency' => 'nullable|string|max:10',
      'user_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:800',
    ]);

  $user = auth()->user();
  $user->first_name = $request->first_name;
  $user->last_name = $request->last_name;
  $user->email = $request->email;
  $user->organization = $request->organization;
  $user->phone_number = $request->phone_number;
  $user->address = $request->address;
  $user->zip_code = $request->zip_code;
  $user->state = $request->state;
  $user->country = $request->country;
  $user->timezone = $request->timezone;
  $user->language = $request->language;
  $user->currency = $request->currency;
  if ($request->hasFile('user_picture')) {
    $file = $request->file('user_picture');
    $path = $file->store('user_pictures', 'public');
    $user->user_picture = $path;
  }
  $user->save();

  return redirect()->back()->with('success', 'Account settings updated successfully.');
  }
}
