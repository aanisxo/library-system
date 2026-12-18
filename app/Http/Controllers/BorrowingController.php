<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'member'])->latest()->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::orderBy('title')->get();
        $members = Member::orderBy('name')->get();
        return view('borrowings.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_id'     => 'required|exists:books,id',
            'member_id'   => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date'    => 'required|date|after_or_equal:borrow_date',
        ]);

        $book = Book::findOrFail($data['book_id']);

        if ($book->copies_available < 1) {
            return back()->withInput()
                ->with('error', 'No copies of "' . $book->title . '" are available.');
        }

        DB::transaction(function () use ($data, $book) {
            Borrowing::create($data + ['status' => 'Borrowed']);
            $book->decrement('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index');
    }

    public function edit(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'member']);
        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $borrowDate = Carbon::parse($borrowing->borrow_date)->toDateString();

        $data = $request->validate([
            'due_date'    => 'required|date|after_or_equal:' . $borrowDate,
            'return_date' => 'nullable|date|after_or_equal:' . $borrowDate,
        ]);

        $returning = !empty($data['return_date']) && $borrowing->status === 'Borrowed';

        DB::transaction(function () use ($data, $borrowing, $returning) {
            $borrowing->update($data + ($returning ? ['status' => 'Returned'] : []));
            if ($returning) {
                $borrowing->book->increment('copies_available');
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing updated.');
    }

    public function destroy(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status === 'Borrowed') {
                $borrowing->book->increment('copies_available');
            }
            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing deleted.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'Returned') {
            return back()->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update([
                'return_date' => now()->toDateString(),
                'status'      => 'Returned',
            ]);
            $borrowing->book->increment('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }

}