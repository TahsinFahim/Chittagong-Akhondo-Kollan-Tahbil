<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpecialAccount;
use App\Models\YearAllotment;
use App\Models\SpecialTransactionProfile;

class SpecialAccountController extends Controller
{
    
    public function create()
    {
        $currentYear = now()->year;

        $lastAccount = SpecialAccount::orderBy('Acc_Id', 'desc')->first();
        $Previous_Total_Benifit = $lastAccount->Previous_Total_Benifit;
       $currentYearTotal = SpecialTransactionProfile::whereYear('Date', $currentYear)
        ->sum('Amount');

$total_remaining_benefit = $Previous_Total_Benifit - $currentYearTotal ;
        return view('special_accounts.create', compact('total_remaining_benefit'));
    }

    
public function store(Request $request)
{
    $validated = $request->validate([
        'Benifit' => 'required|integer|min:0',
        'Education_Fund' => 'required|integer|min:0',
        'Development_Fund' => 'required|integer|min:0',
        'Poor_Fund' => 'required|integer|min:0',
        'Ctg_Tem_Fund' => 'required|integer|min:0',
        'Previous_Total_Benifit' => 'required|integer|min:0',
        'year' => 'nullable|integer|min:2000|max:2100'
    ]);

    
    $lastAccId = SpecialAccount::max('Acc_Id') ?? 0;
    
    $newAccId = $lastAccId + 1;

   
    SpecialAccount::create([
        'Acc_Id' => $newAccId,
        'Benifit' => (int)$validated['Benifit'],
        'Education_Fund' => (int)$validated['Education_Fund'],
        'Development_Fund' => (int)$validated['Development_Fund'],
        'Poor_Fund' => (int)$validated['Poor_Fund'],
        'Ctg_Tem_Fund' => (int)$validated['Ctg_Tem_Fund'],
        'Previous_Total_Benifit' => (int)$validated['Previous_Total_Benifit'],
        'year' => (int)$validated['year']
    ]);

     YearAllotment::create([
                'Year' => (int) date('Y'),
                'Education' => (int) $validated['Education_Fund'],
                'Development' => (int) $validated['Development_Fund'],
                'Poor' => (int) $validated['Poor_Fund'],
                'Ctg_Tem' => (int) $validated['Ctg_Tem_Fund']
            ]);

    return redirect()->back()->with('success', 'Data stored successfully!');
}
}