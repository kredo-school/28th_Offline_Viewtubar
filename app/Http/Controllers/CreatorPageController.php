<?php

namespace App\Http\Controllers;

class CreatorPageController extends Controller
{
    public function show($id)
    {
        return view('creators.show', [
            'creatorId' => $id,
        ]);
    }
}