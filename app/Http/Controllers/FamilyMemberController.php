<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FamilyMember;

class FamilyMemberController extends Controller{

    public function show()
    {
        return FamilyMember::all();
    }
}