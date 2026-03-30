<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganigramMember;
use Illuminate\Http\Request;

class OrganigramController extends Controller
{
    public function index()
    {
        $members = OrganigramMember::with('leader')->orderBy('group')->orderBy('order')->get();
        return view('admin.organigram.index', compact('members'));
    }

    public function create()
    {
        $leaders = OrganigramMember::orderBy('group')->get();
        return view('admin.organigram.create', compact('leaders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'leader_id' => 'nullable|exists:organigram_members,id',
            'group' => 'required|in:OL,UC',
            'order' => 'nullable|integer',
            'photo' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('photo')) {
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('uploads/organigrama'), $filename);
            $data['photo'] = 'uploads/organigrama/' . $filename;
        }

        OrganigramMember::create($data);

        return redirect()->route('admin.organigram.index')->with('success', 'Miembro de organigrama creado.');
    }

    public function edit(OrganigramMember $organigram)
    {
        $leaders = OrganigramMember::where('id', '<>', $organigram->id)->orderBy('group')->get();
        return view('admin.organigram.edit', compact('organigram', 'leaders'));
    }

    public function update(Request $request, OrganigramMember $organigram)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'leader_id' => 'nullable|exists:organigram_members,id',
            'group' => 'required|in:OL,UC',
            'order' => 'nullable|integer',
            'photo' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('photo')) {
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('uploads/organigrama'), $filename);
            $data['photo'] = 'uploads/organigrama/' . $filename;
        }

        $organigram->update($data);

        return redirect()->route('admin.organigram.index')->with('success', 'Miembro de organigrama actualizado.');
    }

    public function destroy(OrganigramMember $organigram)
    {
        $organigram->delete();
        return redirect()->route('admin.organigram.index')->with('success', 'Miembro eliminado.');
    }
}
