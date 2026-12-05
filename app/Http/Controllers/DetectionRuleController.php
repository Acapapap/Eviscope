<?php

namespace App\Http\Controllers;

use App\Models\DetectionRule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DetectionRuleController extends Controller
{
    public function index(Request $request): View
    {
        $totalRules = DetectionRule::count();

        $enabledRules = DetectionRule::where('rule_status', 'enabled')->count();

        $disabledRules = DetectionRule::where('rule_status', 'disabled')->count();

        $highSeverityRules = DetectionRule::where('severity', 'High')->count();

        $query = DetectionRule::with('user');

        // Search by rule name
        if ($request->filled('search')) {
            $query->where('rule_name', 'like', '%' . $request->search . '%');
        }

        // Filter by indicator type
        if ($request->filled('type')) {
            $query->where('indicator_type', $request->type);
        }

        // Filter by severity
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('rule_status', $request->status);
        }

        $rules = $query->latest()->paginate(5)->withQueryString();

        return view('detection-rules.index', compact(
            'totalRules',
            'enabledRules',
            'disabledRules',
            'highSeverityRules',
            'rules'
        ));
    }


    public function toggleStatus(DetectionRule $rule)
    {
        $rule->rule_status = $rule->rule_status === 'enabled'
            ? 'disabled'
            : 'enabled';

        $rule->save();

        return redirect()
            ->route('detection-rules.index')
            ->with('success', 'Detection rule status updated successfully.');
    }
}
