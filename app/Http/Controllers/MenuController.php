<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
class MenuController extends Controller
{
    // 📌 نمایش همه‌ی غذاها
    public function index()
    {
        $menus = Menu::all(); // همه غذاها
        return view('menus.index', compact('menus'));
    }

    // 📌 فرم ساخت غذا
    public function create()
    {
        return view('menus.create');
    }

    public function welcome()
    {
        $menus = Menu::where('is_active', 1)->get();
        return view('welcome', compact('menus'));
    }



    // 📌 ذخیره غذا در دیتابیس
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        Menu::create($request->only('name', 'price'));

        return redirect()->route('menus.index')->with('success', 'غذا با موفقیت اضافه شد');
    }

    // 📌 نمایش جزئیات یک غذا
    public function show(Menu $menu)
    {
        return view('menus.show', compact('menu'));
    }

    // 📌 فرم ویرایش
    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    // 📌 آپدیت غذا
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $menu->update($request->only('name', 'price'));

        return redirect()->route('menus.index')->with('success', 'غذا با موفقیت ویرایش شد');
    }

    // 📌 حذف غذا
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'غذا حذف شد');
    }
}
