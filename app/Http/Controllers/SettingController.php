<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    
    public function index(){

        if(Auth::user()->role_id == 1){
            return view('admin.settings');

        }elseif(Auth::user()->role_id == 2){
            return view('instructor.settings');

        }elseif(Auth::user()->role_id == 3){
            return view('student.settings');
        }
        
    }

    public function changePassword(Request $request)
    {
        $authUser = Auth::user();

            $request->validate([
                'email' => 'required|email',
                'current_password' => 'required',
                'new_password' => 'required|min:6|confirmed',
            ]);
            
            // Student or Instructor: must change their own password and provide correct current password
            if ($request->email !== $authUser->email) {
                return back()->withErrors(['email' => 'You can only change your own password.']);
            }

            if (!Hash::check($request->current_password, $authUser->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $user = $authUser;

            // Update password
            $user->password = Hash::make($request->new_password);
            $user->save();

            return back()->with('success', 'Password changed successfully.');

    } 

    public function changeEmail(Request $request)
    {

        $authUser = Auth::user(); // change email auth

            $request->validate([
                'email' => 'required|email',
                'current_password' => 'required',
                'new_email' =>'required|email|unique:users,email,' . $authUser->id,
            ]);
            

            if ($request->email !== $authUser->email) {
                return back()->withErrors(['email' => 'You can only change your own Email.']);
            }

            if (!Hash::check($request->current_password, $authUser->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            $user = $authUser;

            // Update password
            $user->email = $request->new_email;
            $user->save();

            return back()->with('success', 'Email changed successfully.');

    } 

    // Change Email
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
        ]);

        // Verify password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Check and delete student/instructor record
        if ($user->student) {
            $user->student->delete();
        }

        if ($user->instructor) {
            $user->instructor->delete();
        }

        // Delete user account
        Auth::logout(); // logout user before deleting
        $user->delete();

        return redirect('/')->with('account_deleted', 'Your account has been deleted successfully.');
    } 

}