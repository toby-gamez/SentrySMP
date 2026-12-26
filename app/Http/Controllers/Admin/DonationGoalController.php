<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonationGoal;
use App\Services\DonationGoalService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class DonationGoalController extends Controller
{
    public function __construct(private readonly DonationGoalService $goals) {}

    public function index()
    {
        $this->goals->check();
        $items = DonationGoal::orderByDesc('starts_at')->get()
            ->map(fn ($goal) => [$goal, $this->goals->toArray($goal)]);

        return view('admin.donation-goals.index', compact('items'));
    }

    public function create()
    {
        return view('admin.donation-goals.form', ['goal' => new DonationGoal()]);
    }

    public function store(Request $request)
    {
        DonationGoal::create($this->validated($request));
        $this->goals->check();

        return redirect()->route('admin.donation-goals.index')->with('success', 'Donation goal created.');
    }

    public function edit(DonationGoal $donationGoal)
    {
        return view('admin.donation-goals.form', ['goal' => $donationGoal]);
    }

    public function update(Request $request, DonationGoal $donationGoal)
    {
        $donationGoal->update($this->validated($request, $donationGoal));
        $this->goals->check();

        return redirect()->route('admin.donation-goals.index')->with('success', 'Donation goal saved.');
    }

    public function destroy(DonationGoal $donationGoal)
    {
        $donationGoal->delete();

        return back()->with('success', 'Donation goal deleted.');
    }

    private function validated(Request $request, ?DonationGoal $goal = null): array
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:100'],
            'target_amount' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'command_text'  => ['required', 'string', 'max:2000'],
            'starts_at'     => ['required', 'date'],
            'ends_at'       => ['required', 'date', 'after:starts_at'],
        ]);

        // The form is in local shop time, the database in the app timezone.
        foreach (['starts_at', 'ends_at'] as $field) {
            $data[$field] = Carbon::parse($data[$field], config('shop.timezone'))->setTimezone(config('app.timezone'));
        }

        $overlaps = DonationGoal::when($goal, fn ($q) => $q->whereKeyNot($goal->id))
            ->where('starts_at', '<', $data['ends_at'])
            ->where('ends_at', '>', $data['starts_at'])
            ->exists();

        if ($overlaps) {
            throw ValidationException::withMessages(['starts_at' => 'Only one goal can run at a time: this time window overlaps another goal.']);
        }

        return $data;
    }
}
