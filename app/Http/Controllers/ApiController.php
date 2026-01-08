<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bdo;
use App\Models\Panchayat;
use App\Models\ProjectEntry;
use App\Models\MouzaSetup;
use App\Models\Mouza;
use App\Models\PlotEntry;
use App\Models\BankEntry;
use App\Models\MainBeneficiarys;
use App\Models\ProjectwiseRateSetup;
use App\Models\Beneficiary;
use App\Models\Notice;
use App\Models\Advocate;
use App\Models\Service;
use Carbon\Carbon;

class ApiController extends Controller
{


    // public function View_service_Setup(Request $request)
    // {
    //     $page_title = "Service Setup List";
    //     $menus = session()->get("menu");
    //     $service = Service::get();
    //     $data = compact('page_title', 'menus', 'service');
    //     return view('admin.servisceSetupView')->with($data);
    // }

    // public function service_list_data(Request $request)
    // {
    //     $pageSize = $request->get('page_size', 10);
    //     $services = Service::paginate($pageSize);

    //     if ($request->ajax()) {
    //         return response()->json([
    //             'html' => view('admin.service-list', compact('services'))->render(),
    //             'pagination' => (string) $services->links()]);
    //     }
    // }

    public function get_block(Request $request)
    {
        $sdo_sl = $request->sdo;
        $query = Bdo::query();
        if ($request->sdo != "") {
            $query = $query->where('sdo', $sdo_sl);
        }
        $vehicle_ar = $query->get();
        if (count($vehicle_ar) > 0) {
            $resp['error'] = false;
            $resp['data'] = $vehicle_ar;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            return response($resp, 200);
        }
    }

    public function get_project_block(Request $request)
    {
        $proj = $request->proj;
        $blocks = ProjectEntry::find($proj);
        $block = $blocks->block;
        $blk = explode(",", $block);
        $bdoRecords = array();

        foreach ($blk as $blks) {
            $bdo = Bdo::find($blks);
            if ($bdo) {
                $bdoRecords[] = $bdo; // Add to the array
            }
        }

        if (count($bdoRecords) > 0) {
            $resp['error'] = false;
            $resp['data'] = $bdoRecords;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            return response($resp, 200);
        }
    }

    public function get_gp(Request $request)
    {
        $block = $request->block;
        $query = Panchayat::query();
        if ($request->block != "") {
            $query = $query->where('bcd', $block)->orderBy('pnm', 'ASC');
        }
        $Panchayat = $query->get();
        if (count($Panchayat) > 0) {
            $resp['error'] = false;
            $resp['data'] = $Panchayat;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            return response($resp, 200);
        }
    }

    public function get_mouza(Request $request)
    {
        $proj = $request->proj;
        $block = $request->block;
        $gp = $request->gp;

        $ttl = MouzaSetup::where('proj', $proj)
            ->where('block', $block)
            ->sum('eland');

        $ProjectEntry = ProjectEntry::find($proj);
        $eland = $ProjectEntry->eland;

        $tval = $eland - $ttl;

        $Panchayat = Mouza::where('block', $block)->where('gp', $gp)->get();
        if (count($Panchayat) > 0) {
            $resp['error'] = false;
            $resp['data'] = $Panchayat;
            $resp['val'] = $tval ? $tval : 0;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            $resp['val'] = 0;
            return response($resp, 200);
        }
    }

    public function get_mouza1(Request $request)
    {
        $block = $request->block;

        $query = MouzaSetup::query();

        if ($request->block != "") {
            $query = $query->where('block', $block);
        }
        $MouzaSetup = $query->with('getMOUZA')->get();
        if (count($MouzaSetup) > 0) {
            $resp['error'] = false;
            $resp['data'] = $MouzaSetup;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            return response($resp, 200);
        }
    }

    public function get_mouza_set(Request $request)
    {
        $proj = $request->proj;
        $block = $request->block;

        $MouzaSetup = MouzaSetup::where('proj', $proj)->where('block', $block)->with('getMOUZA')->get();
        $onlyMouzaData = $MouzaSetup->pluck('getMOUZA');

        if (count($onlyMouzaData) > 0) {
            $resp['error'] = false;
            $resp['data'] = $onlyMouzaData;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            return response($resp, 200);
        }
    }

    public function get_val(Request $request)
    {
        $proj = $request->proj;
        $block = $request->block;
        $mouza = $request->mouza;

        $ttl = PlotEntry::where('proj', $proj)
            ->where('mouza', $mouza)
            ->sum('tlis');

        $MouzaSetup = MouzaSetup::where('proj', $proj)
            ->where('block', $block)
            ->where('mouza', $mouza)
            ->select('eland')->first();

        $MouzaSetup ? $eland = $MouzaSetup->eland : $eland = 0;

        $tval = round($eland - $ttl, 4);

        $resp['error'] = false;
        $resp['val'] = $tval ? $tval : 0;
        return response($resp, 200);
    }

    public function get_bank(Request $request)
    {
        isset($request->q) ? $srch = "%" . $request->q . "%" : $srch = '';
        $query = BankEntry::query();
        $srch ? $query->where('BANK_NM', 'LIKE', $srch) : '';

        $BankEntry = $query->paginate(20);
        $BankEntry_Data = $BankEntry->toArray();

        $arr = array();
        $arr2 = array();
        $resp = array();
        foreach ($BankEntry_Data['data'] as $bnn) {
            $arr['id'] = $bnn['sl'];
            $arr['text'] = $bnn['BANK_NM'];
            $arr2[] = $arr;
        }
        $resp['results'] = $arr2;
        return response($resp, 200);
    }

    public function get_remaining_data(Request $request)
    {
        $proj = $request->proj;
        $block = $request->block;
        $gp = $request->gp;
        $mouza = $request->mouza;
        $sl = $request->sl;

        $MouzaSetup = MouzaSetup::find($sl);
        $eland = $MouzaSetup->eland;

        $ttl = MouzaSetup::where('proj', $proj)
            ->where('block', $block)
            ->sum('eland');

        $ttl1 = PlotEntry::where('proj', $proj)
            ->where('block', $block)
            ->where('mouza', $mouza)
            ->sum('tlis');

        $ProjectEntry = ProjectEntry::find($proj);
        $eland1 = $ProjectEntry->eland;

        $tval = round($eland1, 4) - round($ttl, 4);

        $Panchayat = Mouza::where('block', $block)->where('gp', $gp)->get();
        if (count($Panchayat) > 0) {
            $resp['error'] = false;
            $resp['ttl1'] = $ttl1 ? round($ttl1, 4) : 0;
            $resp['remaining'] = ($eland && $ttl1) ? round($eland, 4) - round($ttl1, 4) : 0;
            $resp['tval'] = $tval ? $tval : 0;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['val'] = 0;
            return response($resp, 200);
        }
    }

    public function get_plot(Request $request)
    {
        $proj = $request->proj;
        $block = $request->block;
        $mouza = $request->mouza;
        $plot = $request->plot;

        $PlotEntry = PlotEntry::where('proj', $proj)
            ->where('mouza', $mouza)
            ->where('block', $block)
            ->orderBy('sl', 'asc')
            ->get();

        $resp['error'] = false;
        $resp['data'] = $PlotEntry;
        return response($resp, 200);
    }

    public function get_val_beni(Request $request)
    {
        $proj = $request->proj;
        $block = $request->block;
        $mouza = $request->mouza;
        $plot = $request->plot;

        $ttl = PlotEntry::where('sl', $plot)->first();
        $tlis = round(floatval($ttl->tlis), 4);

        $lis1 = 0;

        $MouzaSetup = MainBeneficiarys::where('proj', $proj)
            ->where('block', $block)
            ->where('mouza', $mouza)
            ->where('plot', $plot)
            ->get();

        if (count($MouzaSetup) > 0) {
            foreach ($MouzaSetup as $key => $value) {
                $liso = floatval($value->lis);
                $lis1 += $liso;
            }
        }

        $lis1 = round($lis1, 4);
        $tval = $tlis - $lis1;
        $tval = round($tval, 4);

        $resp['error'] = false;
        $resp['val'] = $tval ? $tval : 0;
        return response($resp, 200);
    }

    public function ntr_val(Request $request)
    {
        $sl = $request->lt;
        $proj = $request->proj;
        $mouza = $request->mouza;

        $ProjectwiseRateSetup = ProjectwiseRateSetup::where('nol', $sl)->where('proj', $proj)->where('mouza', $mouza)->first();
        return $ProjectwiseRateSetup->lvalue;
    }

    public function get_mouza_project_wise(Request $request)
    {
        $proj = $request->proj;


        $MouzaSetup = MouzaSetup::where('proj', $proj)->with('getMOUZA')->get();
        // $onlyMouzaData = $MouzaSetup->pluck('getMOUZA');

        if (count($MouzaSetup) > 0) {
            $resp['error'] = false;
            $resp['data'] = $MouzaSetup;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            return response($resp, 200);
        }
    }

    public function spot_edits(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'sl' => 'required|integer', // Ensure 'sl' is an integer
            'fn' => 'required|string', // Ensure 'fn' is a valid column name
            'fv' => 'required',        // Value to update is required
            'model' => 'required|string', // Ensure 'model' is a valid class
        ]);

        try {
            $sl = $validated['sl'];
            $fn = $validated['fn'];
            $fv = rawurldecode($validated['fv']);
            $model = 'App\Models\\' . rawurldecode($validated['model']);
            // Validate model class
            if (!class_exists($model)) {
                return response(['error' => true, 'message' => 'Invalid model'], 400);
            }

            // Update the record
            $update = $model::where('sl', $sl)->update([$fn => $fv]);
            if ($update) {
                return response(['error' => false, 'message' => 'Record updated successfully'], 200);
            } else {
                return response(['error' => true, 'message' => 'Update failed'], 500);
            }
        } catch (\Exception $e) {
            return response(['error' => true, 'message' => $e->getMessage()], 500);
        }
    }

    public function payment_updates($sl = '')
    {
        try {
            if ($sl == '') {
                return response(['error' => true, 'message' => 'Invalid Data'], 400);
            }

            // Update the record
            $update = MainBeneficiarys::where('sl', $sl)->update(['paystat' => 1]);
            if ($update) {
                return response(['error' => false, 'message' => 'Record updated successfully'], 200);
            } else {
                return response(['error' => true, 'message' => 'Update failed'], 500);
            }
        } catch (\Exception $e) {
            return response(['error' => true, 'message' => $e->getMessage()], 500);
        }
    }

    public function beneficiary_date_assign(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date', // Ensure date is valid
            'abc' => 'required|string' // Ensure abc is a string
        ]);

        // Decode and process inputs
        $date = rawurldecode($validated['date']);
        $slValues = explode(",", rawurldecode($validated['abc']));

        // Batch update records
        $updated = MainBeneficiarys::whereIn('sl', $slValues)->update(['rdt' => $date]);

        // Return response based on result
        if ($updated) {
            return response()->json(['error' => false, 'message' => 'Record updated successfully'], 200);
        } else {
            return response()->json(['error' => true, 'message' => 'Update failed or no records were affected'], 500);
        }
    }
    public function beneficiary_date_assign_for_handover(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date', // Ensure date is valid
            'abc' => 'required|string' // Ensure abc is a string
        ]);

        // Decode and process inputs
        $date = rawurldecode($validated['date']);
        $slValues = explode(",", rawurldecode($validated['abc']));

        // Batch update records
        $updated = MainBeneficiarys::whereIn('sl', $slValues)->update(['hdt' => $date, 'hstat' => 1]);

        // Return response based on result
        if ($updated) {
            return response()->json(['error' => false, 'message' => 'Record updated successfully'], 200);
        } else {
            return response()->json(['error' => true, 'message' => 'Update failed or no records were affected'], 500);
        }
    }

    public function dashboard_filter(Request $request)
    {
        $proj = $request->proj ?? null;
        $block = $request->block ?? null;
        $mouza = $request->mouza ?? null;
        $plot = $request->plot ?? null;

        $PlotEntry = PlotEntry::query();
        if ($proj) {
            $PlotEntry->where('proj', $proj);
        }
        if ($block) {
            $PlotEntry->where('block', $block);
        }
        if ($mouza) {
            $PlotEntry->where('mouza', $mouza);
        }

        $PlotEntrys = $PlotEntry->orderBy('proj')->get();
        foreach ($PlotEntrys as $plot) {
            $tlis = $plot->tlis;
            $psl = $plot->sl;

            $MainBeneficiarys = MainBeneficiarys::query();
            $MainBeneficiarys->where('proj', $psl);
            if ($block) {
                $MainBeneficiarys->where('block', $block);
            }
            if ($mouza) {
                $MainBeneficiarys->where('mouza', $mouza);
            }

            $MainBeneficiarys->where('paystat', 1)->whereNotNull('rdt');
            $ttl2 = $MainBeneficiarys->sum('lis');
            $rrt = round(($tlis - $ttl2), 4);
        }

        /* beneficiarys */
        $Beneficiary = Beneficiary::query();
        $Beneficiary_data = $Beneficiary->orderBy('sl')->get();
        $total_beni = count($Beneficiary_data);

        foreach ($Beneficiary_data as $ro) {
            $MainBeneficiarys = MainBeneficiarys::query();
            $MainBeneficiarys->where('beni', $ro->sl);
            if ($proj) {
                $MainBeneficiarys->where('proj', $proj);
            }
            if ($block) {
                $MainBeneficiarys->where('block', $block);
            }
            if ($mouza) {
                $MainBeneficiarys->where('mouza', $mouza);
            }

            $assign_beni = $MainBeneficiarys->get();
        }

        $beni_pending = round(($total_beni - count($assign_beni)), 4);

        /* notice */
        $Notice = Notice::query();
        $Notice_data = $Notice->orderBy('sl')->get();
        $total_notice = count($Notice_data);

        foreach ($Notice_data as $row) {

            $MainBeneficiarys = MainBeneficiarys::query();
            $MainBeneficiarys->where('nstat', 1);
            $MainBeneficiarys->where('ndt', $row->dtt);
            $MainBeneficiarys->where('ltr', $row->ltr);

            if ($proj) {
                $MainBeneficiarys->where('proj', $proj);
            }
            if ($block) {
                $MainBeneficiarys->where('block', $block);
            }
            if ($mouza) {
                $MainBeneficiarys->where('mouza', $mouza);
            }

            $notice_beni = $MainBeneficiarys->get();
        }

        $notice_pending = round(($total_notice - count($notice_beni)), 4);

        /* Handover */
        $PlotEntry2 = PlotEntry::query();
        if ($proj) {
            $PlotEntry2->where('proj', $proj);
        }
        if ($block) {
            $PlotEntry2->where('block', $block);
        }
        if ($mouza) {
            $PlotEntry2->where('mouza', $mouza);
        }

        $PlotEntrys2 = $PlotEntry2->orderBy('proj')->get();

        foreach ($PlotEntrys2 as $plot2) {
            $tlis = $plot2->tlis;
            $psl2 = $plot2->sl;
            $proj2 = $plot2->proj;
            $block2 = $plot2->block;
            $mouza2 = $plot2->mouza;

            $results = MainBeneficiarys::query();
            $results->where('proj', $proj2);
            $results->where('block', $block2);
            $results->where('mouza', $mouza2);
            $results->where('paystat', 1);
            $ttl22 = $results->sum('lis');


            $MainBeneficiarys = MainBeneficiarys::query();
            $MainBeneficiarys->where('proj', $proj2);
            $MainBeneficiarys->where('plot', $psl2);
            if ($block) {
                $MainBeneficiarys->where('block', $block2);
            }
            if ($mouza) {
                $MainBeneficiarys->where('mouza', $mouza2);
            }

            $MainBeneficiarys->where('hstat', 1);

            $handover = $MainBeneficiarys->sum('lis');
            $remain2 = round($handover - $ttl22, 4);
        }


        /* fund */
        $ProjectwiseRateSetup = ProjectwiseRateSetup::query();
        if ($proj) {
            $ProjectwiseRateSetup->where('proj', $proj);
        }
        if ($block) {
            $ProjectwiseRateSetup->where('block', $block);
        }
        if ($mouza) {
            $ProjectwiseRateSetup->where('mouza', $mouza);
        }

        $total_fund = $ProjectwiseRateSetup->sum('lvalue');
        $projectwiseratesetupdata = $ProjectwiseRateSetup->get();
        foreach ($projectwiseratesetupdata as $mm) {
            $prproj = $mm->proj;
            $prsl = $mm->sl;
            $prmouza = $mm->mouza;
            $prnol = $mm->nol;
            $lvalue = $mm->lvalue;

            $results = MainBeneficiarys::query();
            $results->where('proj', $prproj);
            $results->where('ltp', $prnol);
            $results->where('mouza', $prmouza);
            $results->where('paystat', 1);
            $ttl_payment = $results->sum('lis');

            $remain_fund = round($total_fund - $ttl_payment, 4);
        }

        return response()->json([
            'error' => false,
            'message' => 'Data Found',
            // Land
            'required_land' =>  round($tlis, 4) ?? 0,
            'required_done' => round($ttl2, 4) ?? 0,
            'required_pending' => $rrt ?? 0,
            // Beneficiary
            'total_beni' => round($total_beni) ?? 0,
            'assign_beni' => round(count($assign_beni), 4) ?? 0,
            'beni_pending' => round($beni_pending, 4) ?? 0,
            // Notice
            'total_notice' => round($total_notice, 4) ?? 0,
            'notice_pending' => $notice_pending ?? 0,
            'done_notice_beni' => round(count($notice_beni), 4) ?? 0,
            // Notice
            'registration_ttl' => round($ttl22, 4) ?? 0,
            'registration_pending' => $remain2 ?? 0,
            'registration_done' => round($handover, 4) ?? 0,
            // fund
            'total_fund_received' => round($total_fund, 4) ?? 0,
            'total_payment_released' => $ttl_payment ?? 0,
            'balance_fund' => round($remain_fund, 4) ?? 0,
        ]);
    }

    public function get_advocate(Request $request)
    {
        $Advocate = Advocate::get();
        if (count($Advocate) > 0) {
            $resp['error'] = false;
            $resp['data'] = $Advocate;
            return response($resp, 200);
        } else {
            $resp['error'] = true;
            $resp['data'] = "Data Not Found.";
            return response($resp, 200);
        }
    }

    public function advocate_payments($blno)
    {
        try {
            if ($blno == '') {
                return response(['error' => true, 'message' => 'Invalid Data'], 400);
            }
            $update = \App\Models\BillGenerate::where('billno', $blno)->update(['stat' => 1]);
            if ($update) {
                return response(['error' => false, 'message' => 'Payment successfully'], 200);
            } else {
                return response(['error' => true, 'message' => 'Payment failed'], 500);
            }
        } catch (\Exception $e) {
            return response(['error' => true, 'message' => $e->getMessage()], 500);
        }
    }


}
