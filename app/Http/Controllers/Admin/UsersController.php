<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }   
    
    // this function will open the index page of users
    public function index()
    {
        $all_users = $this->user->withTrashed()->latest()->paginate(10);
        return view('admin.users.index')->with('all_users', $all_users);
    }
    
    // this function will deactivate the user
    public function deactivate($id)
    {
        $this->user->destroy($id);
        return redirect()->back();
    }
    
    // this function will activate the user
    public function activate($id)
    {
        $this->user->onlyTrashed()->findOrFail($id)->restore();
        return redirect()->back();
    }


}
