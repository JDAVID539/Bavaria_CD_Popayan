<?php

namespace App\Http\Controllers;

use App\Models\OrganigramMember;

class OrganigramController extends Controller
{
    public function index()
    {
        $members = OrganigramMember::with('leader')->orderBy('group')->orderBy('order')->get();
        return view('organigram', compact('members'));
    }
}
