<?php

namespace App\Http\Controllers;

use App\Models\FraudAlert;
use App\Models\FraudRiskScore;
use App\Models\DuplicateCandidate;
use App\Models\Blacklist;
use App\Models\Beneficiary;
use Illuminate\Http\Request;

class AdminFraudController extends Controller
{
    public function index(Request $request)
    {
        $alerts = FraudAlert::with('subject')->latest()->paginate(15, ['*'], 'alerts_page');
        $highRiskScores = FraudRiskScore::with('subject')->where('score', '>=', 30)->latest()->paginate(15, ['*'], 'scores_page');
        $duplicates = DuplicateCandidate::with(['primaryBeneficiary', 'duplicateBeneficiary'])->latest()->paginate(15, ['*'], 'dups_page');
        $blacklists = Blacklist::latest()->paginate(15, ['*'], 'blacklists_page');

        $totalScanned = Beneficiary::count();
        $highRiskCount = FraudRiskScore::where('score', '>=', 60)->count();
        $unresolvedAlertsCount = FraudAlert::unresolved()->count();
        $blacklistCount = Blacklist::where('is_active', true)->count();

        return view('admin.fraud.index', compact(
            'alerts',
            'highRiskScores',
            'duplicates',
            'blacklists',
            'totalScanned',
            'highRiskCount',
            'unresolvedAlertsCount',
            'blacklistCount'
        ));
    }

    public function resolveAlert(Request $request, FraudAlert $alert)
    {
        $alert->update([
            'is_resolved' => true,
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
            'resolution_note' => $request->input('note', 'Manually verified by admin.'),
        ]);

        return redirect()->back()->with('success', 'Fraud alert marked as resolved.');
    }

    public function blacklistBeneficiary(Request $request, Beneficiary $beneficiary)
    {
        Blacklist::create([
            'identity_type' => $beneficiary->identity_type ?? 'nid',
            'identity_no'   => $beneficiary->identity_no,
            'mobile'        => $beneficiary->mobile,
            'name'          => $beneficiary->primary_person_name,
            'reason'        => $request->input('reason', 'Fraudulent application detected by Admin.'),
            'is_active'     => true,
            'added_by'      => auth()->id(),
        ]);

        $beneficiary->update(['status' => 'blacklisted']);

        return redirect()->back()->with('success', 'Beneficiary has been blacklisted.');
    }
}
