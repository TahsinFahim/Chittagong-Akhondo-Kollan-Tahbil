<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpecialTransactionProfile;
use App\Models\YearAllotment;

class SpecialTransactionProfileController extends Controller
{
    public function create()
    {  
        
        $year = date('Y');
        
$costAmount = SpecialTransactionProfile::where('Cause', 'Scholarship')
              ->whereYear('Date', $year)
              ->sum('Amount');
              
       $previousYear = date('Y', strtotime('-1 year'));
       
       $allotment = YearAllotment::where('Year',2015)->firstOrFail()->Education;
    
       $availableAmount = $allotment - $costAmount;
  
        return view('Admin.transactions.create', compact('availableAmount'));
    }
    public function development()
    { $year = date('Y');
$costAmount = SpecialTransactionProfile::where(function($query) {
                  $query->where('Cause', 'Scholarship')
                        ->orWhere('Cause', 'Repair');
              })
              ->whereYear('Date', $year)
              ->sum('Amount');
       $previousYear = date('Y', strtotime('-1 year'));
       $allotment = YearAllotment::where('Year',2015)->firstOrFail()->Development;
       $availableAmount = $allotment - $costAmount;
     
        return view('Admin.transactions.development', compact('availableAmount'));
    }
    public function poor()
    { $year = date('Y');
$costAmount = SpecialTransactionProfile::where(function($query) {
                  $query->where('Cause', 'Marriage')
                        ->orWhere('Cause', 'Accident')
                        ->orWhere('Cause', 'Treatment');
              })
              ->whereYear('Date', $year)
              ->sum('Amount');
       $previousYear = date('Y', strtotime('-1 year'));
       $allotment = YearAllotment::where('Year',2015)->firstOrFail()->Poor;
       $availableAmount = $allotment - $costAmount;
     
        return view('Admin.transactions.poor', compact('availableAmount'));
    }
    public function ctgTF()
    { $year = date('Y');
$costAmount = SpecialTransactionProfile::where(function($query) {
                  $query->where('Cause', 'Stationary');
                        
              })
              ->whereYear('Date', $year)
              ->sum('Amount');
       $previousYear = date('Y', strtotime('-1 year'));
       $allotment = YearAllotment::where('Year',2015)->firstOrFail()->Ctg_Tem;
       $availableAmount = $allotment - $costAmount;
     
        return view('Admin.transactions.Ctg_Tem', compact('availableAmount'));
    }

    public function store(Request $request)
    {
       
        $lastTransId = SpecialTransactionProfile::max('Trans_Id') ?? 0;
        $newTransId = $lastTransId + 1;

        
        $validatedData = $request->validate([
            'Date' => 'required|date',
            'Mondoli_Name' => 'string',
            'Name' => 'string',
            'Class' => 'string',
            'Amount' => 'required|numeric',
            'Cause' => 'required|string',
        ]);

        // Add Trans_Id manually
        $validatedData['Trans_Id'] = $newTransId;

        // Create the new transaction
        SpecialTransactionProfile::create($validatedData);

        return redirect()->back()->with('success', 'Transaction added successfully.');
    }
}