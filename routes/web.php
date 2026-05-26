<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Helper Functions
|--------------------------------------------------------------------------
*/

function getLeadStats(): array
{
    return [
        'new' => DB::table('leads')->where('stage', 'new')->count(),
        'contacted' => DB::table('leads')->where('stage', 'contacted')->count(),
        'booked' => DB::table('leads')->where('stage', 'booked')->count(),
        'closed' => DB::table('leads')->where('stage', 'closed')->count(),
    ];
}

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/demo/restaurants', function () {
    return view('demos.restaurants');
});

Route::get('/demo/salons', function () {
    return view('demos.salons');
});

Route::get('/demo/clinics', function () {
    return view('demos.clinics');
});

/*
|--------------------------------------------------------------------------
| Lead Capture
|--------------------------------------------------------------------------
*/

Route::post('/lead', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'business' => 'nullable|string|max:150',
        'message' => 'nullable|string|max:1000',
    ]);

    DB::table('leads')->insert([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'business' => $validated['business'] ?? null,
        'message' => $validated['message'] ?? null,
        'status' => 'pending',
        'stage' => 'new',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    Log::info('New Krysalis Lead', $validated);

    Mail::raw(
        "New Lead\n\n" .
        "Name: {$validated['name']}\n" .
        "Email: {$validated['email']}\n" .
        "Business: " . ($validated['business'] ?? 'N/A') . "\n" .
        "Message: " . ($validated['message'] ?? 'N/A'),
        function ($message) use ($validated) {
            $message->to('clarisseamurao04@gmail.com')
                ->replyTo($validated['email'])
                ->subject('New Website Inquiry');
        }
    );

    return response()->json(['status' => 'saved']);
});

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect('/admin/leads');
    })->name('dashboard');
    Route::post('/admin/leads/{id}/archive', function ($id) {
    DB::table('leads')->where('id', $id)->update([
        'deleted_at' => now(),
        'updated_at' => now(),
    ]);

    return back();
});
Route::get('/admin/leads/archived', function () {
    $leads = DB::table('leads')
        ->whereNotNull('deleted_at')
        ->latest()
        ->get();

    return view('admin.leads', [
        'leads' => $leads,
        'stats' => getLeadStats(),
        'currentStage' => 'archived',
    ]);
});
Route::post('/admin/leads/{id}/archive', function ($id) {
    DB::table('leads')->where('id', $id)->update([
        'deleted_at' => now(),
        'updated_at' => now(),
    ]);

    return back();
});

    Route::get('/admin/leads', function () {
        return redirect('/admin/leads/new');
    });

    Route::get('/admin/leads/{stage}', function ($stage) {
        $allowedStages = ['new', 'contacted', 'booked', 'closed'];

        if (!in_array($stage, $allowedStages)) {
            abort(404);
        }

        $search = request('search');

        $leads = DB::table('leads')
            ->where('stage', $stage)
            ->whereNull('deleted_at')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('business', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.leads', [
            'leads' => $leads,
            'stats' => getLeadStats(),
            'currentStage' => $stage,
        ]);
    });

    Route::post('/admin/leads/{id}/stage/{stage}', function ($id, $stage) {
        $allowedStages = ['new', 'contacted', 'booked', 'closed'];

        if (!in_array($stage, $allowedStages)) {
            abort(400, 'Invalid stage.');
        }

        $updates = [
            'stage' => $stage,
            'updated_at' => now(),
        ];

        if ($stage === 'contacted') {
            $updates['contacted_at'] = now();
            $updates['last_contacted_at'] = now();
        }

        if ($stage === 'booked') {
            $updates['booked_at'] = now();
        }

        if ($stage === 'closed') {
            $updates['closed_at'] = now();
        }

        DB::table('leads')->where('id', $id)->update($updates);

        return redirect('/admin/leads/' . $stage);
    });

    Route::post('/admin/leads/{id}/contacted-now', function ($id) {
    $lead = DB::table('leads')->where('id', $id)->first();

    if (!$lead) {
        abort(404);
    }

    Mail::raw(
        "Hi {$lead->name},\n\n" .
        "Thank you for reaching out to Krysalis.\n\n" .
        "I received your website inquiry and would like to learn more about your business needs.\n\n" .
        "If you're available, you can reply to this email with your preferred time, or book a strategy call here:\n\n" .
        "https://calendly.com/clarisseamurao04/new-meetingfree-website-strategy-call\n\n" .
        "Best,\n" .
        "Krysalis",
        function ($message) use ($lead) {
            $message->to($lead->email)
                ->subject('Following up on your Krysalis inquiry');
        }
    );

    DB::table('leads')->where('id', $id)->update([
        'stage' => 'contacted',
        'contacted_at' => now(),
        'last_contacted_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect('/admin/leads/contacted');
});

    Route::post('/admin/leads/{id}/notes', function (Request $request, $id) {
        DB::table('leads')->where('id', $id)->update([
            'notes' => $request->input('notes'),
            'updated_at' => now(),
        ]);

        return back();
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';