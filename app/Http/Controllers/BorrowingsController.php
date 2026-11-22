<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class BorrowingsController extends Controller
{
    public function borrowings(){
        $borrowings = auth()->user()->borrowings;
        return response()->json($borrowings);
    }

    public function borrow(Request $request){
        $data = $request->validate([
            "book_id"        => "required|exists:books,id",
            "borrowing_date" => ["required", "date"],
            "return_date"    => ["required", "date"]
        ]);

        auth()->user()->borrowings()->attach([
            "book_id" => $data["book_id"],
        ], [
            "borrowing_date" => $data["borrowing_date"],
            "return_date"    => $data["return_date"],
            "is_returned"    => false
        ]);
        return response()->json(["message" => "borrowings created sucessfully"]);
    }

    public function delete($id){
        auth()->user()->borrowings()->detach($id);
        return response()->json(["message" => "removed"]);
    }

    public function markAsReturned(Request $request){
        $request->validate([
            "customer_id" => ["required", "exists:customers,id"],
            "book_id"     => ["required", "exists:books,id"],
        ]);

        $customer = Customer::find($request->customer_id);

        $borrowing = $customer->borrowings()
            ->wherePivot("book_id", $request->book_id)
            ->wherePivot("is_returned", false)
            ->first();

        if (!$borrowing) {
            return response()->json([
                "message" => "This customer has no open borrowing for this book"
            ], 404);
        }

        $customer->borrowings()
            ->wherePivot("is_returned", false)
            ->updateExistingPivot($request->book_id, [
                "is_returned" => true,
            ]);

        return response()->json([
            "message"        => "Book marked as returned",
            "customer_id"    => $customer->id,
            "book_id"        => $borrowing->id,
            "borrowing_date" => $borrowing->pivot->borrowing_date,
        ]);
    }
}
