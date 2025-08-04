<?php

namespace App\Http\Controllers\User;

use App\Models\Item;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class ItemController extends Controller
{
    public function show(Item $item)
    {
        return view('user.items.show', compact('item'));
    }
}
