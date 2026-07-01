<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Research;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class commentController extends Controller
{
    public function index($id)
    {
        $research = Research::with('comments')->findOrFail($id);
        $commentsCount = $research->comments->count();
        if(Auth::check()){
            if(Auth::user()->role_id == 1){
                return view('admin.comment', compact('research', 'commentsCount'));
            }
        }
        return view('admin.comment.comment', compact('research', 'commentsCount'));
    }

    public function store(Request $request, $id){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'comment' => 'required|string|max:1000',
        ]);

        Comment::create([
            'research_id' => $id,
            'name' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment,
        ]);

        return back()->with('send', 'Your comment has been posted.');
    }

    public function edit($id){
        $comment = Comment::findOrFail($id);
        return view('admin.comment.edit', compact('comment'));
    }

    public function update(Request $request,$id){

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'comment' => 'required|string|max:1000',
        ]);

        $comment = Comment::findOrFail($id);
        $comment->name = $request->name;
        $comment->email = $request->email;
        $comment->comment = $request->comment;
        $comment->save();
        return redirect()->route('research.index')->with('success', 'Comment updated successfully.');
    }

    public function destroy($id){
        $comment = Comment::findOrFail($id);
        $comment->delete();
        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }


}
