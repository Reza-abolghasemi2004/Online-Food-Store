<?php

namespace App\Models;

// App\Http\Controllers\CommentController.php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Menu;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Menu $menu)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        // ذخیره کامنت
        Comment::create([
            'user_id'    => auth()->id(),
            'menu_id'    => $menu->id,
            'content'    => $request->input('content'),
            'is_approved'=> true,
        ]);

        // آپدیت میانگین rating
        $newAvg = ($menu->avg_rating * $menu->comments()->count() + $request->rating) / ($menu->comments()->count() + 1);
        $menu->update(['avg_rating' => $newAvg]);

        return back()->with('success','نظر و امتیاز ثبت شد ✅');
    }
}
