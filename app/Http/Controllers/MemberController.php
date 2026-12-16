<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::all();
    
        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('members.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'member_no' => 'required|string|max:255|unique:members,member_no',
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|regex:/^\+?[0-9]{7,15}$/',
    ]);

    Member::create($validated);

    return redirect()->route('members.index')
        ->with('success', 'Member added successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
{
    return view('members.edit', compact('member'));
}

public function update(Request $request, Member $member)
{
    $validated = $request->validate([
        'member_no' => 'required|string|max:255|unique:members,member_no,' . $member->id,
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required','regex:/^\+?[0-9]{7,15}$/',
    ]);

    $member->update($validated);

    return redirect()->route('members.index')
        ->with('success', 'Member updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        if (Borrowing::where('member_id', $member->id)->exists()) {
            return redirect()->route('members.index')
                ->with('error', 'Cannot delete member with borrowing records.');
        }
    
        $member->delete();
    
        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }
}
