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

function getAdminLeadsByStatus(string $status)
{
    $search = request('search');

    return DB::table('leads')
        ->where('status', $status)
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
}

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

/*
|--------------------------------------------------------------------------
| Lead Capture (Public)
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
| Authenticated Routes (Protected)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    | Dashboard (default Breeze)
    */
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    /*
    | Admin Leads (PROTECTED)
    */

    Route::get('/admin/leads', function () {
        return view('admin.leads', [
            'leads' => getAdminLeadsByStatus('pending'),
            'status' => 'pending',
            'stats' => getLeadStats(),
        ]);
    });

    Route::get('/admin/leads/done', function () {
        return view('admin.leads', [
            'leads' => getAdminLeadsByStatus('done'),
            'status' => 'done',
            'stats' => getLeadStats(),
        ]);
    });

    Route::get('/admin/leads/deleted', function () {
        return view('admin.leads', [
            'leads' => getAdminLeadsByStatus('deleted'),
            'status' => 'deleted',
            'stats' => getLeadStats(),
        ]);
    });

    /*
    | Lead Actions
    */

    Route::post('/admin/leads/{id}/done', function ($id) {
        DB::table('leads')->where('id', $id)->update([
            'status' => 'done',
            'updated_at' => now()
        ]);
        return back();
    });

    Route::post('/admin/leads/{id}/pending', function ($id) {
        DB::table('leads')->where('id', $id)->update([
            'status' => 'pending',
            'updated_at' => now()
        ]);
        return back();
    });

    Route::post('/admin/leads/{id}/delete', function ($id) {
        DB::table('leads')->where('id', $id)->update([
            'status' => 'deleted',
            'updated_at' => now()
        ]);
        return back();
    });

    Route::post('/admin/leads/{id}/stage/{stage}', function ($id, $stage) {

        $allowed = ['new', 'contacted', 'booked', 'closed'];
        if (!in_array($stage, $allowed)) abort(400);

        DB::table('leads')->where('id', $id)->update([
            'stage' => $stage,
            'updated_at' => now()
        ]);

        return back();
    });

    Route::post('/admin/leads/{id}/notes', function (Request $request, $id) {
        DB::table('leads')->where('id', $id)->update([
            'notes' => $request->input('notes'),
            'updated_at' => now()
        ]);
        return back();
    });

    Route::post('/admin/leads/{id}/contacted-now', function ($id) {
        DB::table('leads')->where('id', $id)->update([
            'stage' => 'contacted',
            'last_contacted_at' => now(),
            'updated_at' => now()
        ]);
        return back();
    });

    /*
    | Profile Routes (default)
    */

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


require __DIR__.'/auth.php';

Route::get('/demo/restaurants', function () {
    return view('demos.restaurants');
});

Route::get('/demo/salons', function () {
    return view('demos.salons');
});

Route::get('/demo/clinics', function () {
    return view('demos.clinics');
});