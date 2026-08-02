<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BtechFeeStructure;
use App\Models\BtechLateralFee;
use App\Models\DiplomaLateralFee;
use App\Models\DiplomaRegularFee;
use App\Models\MBAFee;
use App\Models\PlusTwoFee;
use Illuminate\Http\Request;

class FeeListController extends Controller
{
    public function index()
    {
        $btechRegularFees = BtechFeeStructure::with('course')->first();
        // dd($btechRegularFees);
        $btechLateralrFees = BtechLateralFee::first();
        $diplomaRegularFees = DiplomaRegularFee::with('course')->first();
        $diplomaLateralFees = DiplomaLateralFee::first();
        $mbaFees = MBAFee::with('course')->first();
        $plusTwoFees = PlusTwoFee::with('course')->first();

        return view('admin.all_fee_structure.index', compact('btechRegularFees', 'btechLateralrFees', 'diplomaRegularFees', 'diplomaLateralFees', 'mbaFees', 'plusTwoFees'));
    }

    public function show($id)
    {
        $btech_fee_detail = BtechFeeStructure::find($id);
        $diploma_fee_detail = DiplomaRegularFee::find($id);
        $mba_fee_detail = MBAFee::find($id);
        $plus_two_fee_detail = PlusTwoFee::find($id);

        return view('admin.all_fee_structure.details', compact('btech_fee_detail', 'diploma_fee_detail', 'mba_fee_detail', 'plus_two_fee_detail'));
    }

    public function mba_fee($id)
    {
        $mba_fee_detail = MBAFee::find($id);
        return view('admin.all_fee_structure.mba_fee_details', compact('mba_fee_detail'));
    }

    public function plus_two_fee($id)
    {
        $plus_two_fee_detail = PlusTwoFee::find($id);
        return view('admin.all_fee_structure.plus_two_fee_details', compact('plus_two_fee_detail'));
    }
    public function btech_fee($id)
    {
        $btech_fee_detail = BtechFeeStructure::find($id);
        $btech_lateral_fee_detail = BtechLateralFee::first();
        // dd($btech_lateral_fee_detail);
        return view('admin.all_fee_structure.btech_fee_details', compact('btech_fee_detail', 'btech_lateral_fee_detail'));
    }
    public function diploma_fee($id)
    {
        $diploma_fee_detail = DiplomaRegularFee::find($id);
        $diploma_lateral_fee_detail = DiplomaLateralFee::first();
        return view('admin.all_fee_structure.diploma_fee_details', compact('diploma_fee_detail', 'diploma_lateral_fee_detail'));
    }
}
