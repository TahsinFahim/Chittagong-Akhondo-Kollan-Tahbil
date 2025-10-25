<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransectionProfile;
use App\Models\Member;

class TransectionHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{
    // Set default date range (today)
    $startDate = $request->query('start_date') ?? now()->format('Y-m-d');
    $endDate = $request->query('end_date') ?? now()->format('Y-m-d');
    
    // Validate that end date is not before start date
    if ($endDate < $startDate) {
        $endDate = $startDate;
    }
    
    // Get transactions between the selected date range
    $transactions = TransectionProfile::whereBetween('Date', [$startDate, $endDate])
                    ->orderBy('Date', 'asc')
                    ->get();
    
    // Pass the transactions and dates to the view
    return view('user.transectionHistory.index', [
        'transactions' => $transactions,
        'startDate' => $startDate,
        'endDate' => $endDate,
    ]);
}
    public function Admin_index(Request $request)
    {
        $selectedDate = $request->query('date') ?? now()->format('Y-m-d');
      
        $transactions = TransectionProfile::where('Date', $selectedDate)->get();
    
        // Pass the transactions and the selected date to the view
        return view('Admin.Report.index', [
            'transactions' => $transactions,
           'selectedDate' => $selectedDate,
        ]);
    }
    
    public function create(){
        $transections = TransectionProfile::all();
        return view('Admin.view_transection.view_transection', compact('transections'));
    }
    
    
    public function monthlyReport(Request $request)
    {
        // Get the 'year' and 'month' query parameters, or default to current year and month
        $selectedYear = $request->query('year', now()->year);  // Default to current year
        $selectedMonth = $request->query('month', now()->format('m'));  // Default to current month
    
        // Fetch transactions for the selected year and month
        $transactions = TransectionProfile::whereYear('Date', $selectedYear)
                                          ->whereMonth('Date', $selectedMonth)
                                          ->get();
    
        // Pass the transactions, selected month, and selected year to the view
        return view('user.transectionHistory.monthlyReport', [
            'transactions' => $transactions,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
        ]);
    }
    public function admin_monthlyReport(Request $request)
    {
        // Get the 'year' and 'month' query parameters, or default to current year and month
        $selectedYear = $request->query('year', now()->year);  // Default to current year
        $selectedMonth = $request->query('month', now()->format('m'));  // Default to current month
    
        // Fetch transactions for the selected year and month
        $transactions = TransectionProfile::whereYear('Date', $selectedYear)
                                          ->whereMonth('Date', $selectedMonth)
                                          ->get();
    
        // Pass the transactions, selected month, and selected year to the view
        return view('Admin.Report.monthlyReport', [
            'transactions' => $transactions,
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
        ]);
    }
    

    public function findByMemberId(Request $request)
{
    // Get the Member_ID from the request
    $memberId = $request->input('member_id');

    // Fetch the transactions for the given Member_ID
    $transactions = TransectionProfile::where('Member_ID', $memberId)->get();

    // Return the view with transactions and Member_ID
    return view('user.transectionHistory.memberReport', [
        'transactions' => $transactions,
        'memberId' => $memberId,
    ]);
}

    public function admin_findByMemberId(Request $request)
{ 
    // Get the Member_ID from the request
    $memberId = $request->input('member_id');

    // Fetch the transactions for the given Member_ID
    $transactions = TransectionProfile::where('Member_ID', $memberId)->get();

    // Return the view with transactions and Member_ID
    return view('Admin.Report.memberReport', [
        'transactions' => $transactions,
        'memberId' => $memberId,
    ]);
}


public function updateCreate(){
    $transections = TransectionProfile::all();
    return view('Admin.edit_transection.edit_transection', compact('transections'));
}

public function update(Request $request)
{
    $validatedData = $request->validate([
        'transaction_id' => 'required|exists:Transection_Profile,Trans_ID',
        'new_debit' => 'required|numeric',
        'new_credit' => 'required|numeric',
        'transactionType' => 'required|in:debit,credit',
    ]);

    $transaction = TransectionProfile::find($validatedData['transaction_id']);

    if ($transaction) {
        // Update both debit and credit with the calculated values
        $transaction->Debit = $validatedData['new_debit'];
        $transaction->Credit = $validatedData['new_credit'];
        $transaction->save();

        return redirect()->back()->with('success', 'Transaction updated successfully.');
    }

    return redirect()->back()->withErrors(['error' => 'Transaction not found.']);
}

}