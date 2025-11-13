<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\HMISApiService;
use Illuminate\Support\Facades\Session;

class PatientPortalController extends Controller
{
    protected $api;

    public function __construct(HMISApiService $api)
    {
        $this->api = $api;
    }

    public function landing()
    {
        return view('landing');
    }

    public function home()
    {
        $patientName = Session::get('patient_name');
        // optional: fetch quick data if logged in
        $appointments = Session::get('appointments', []);
        $records = Session::get('records', []);
        $latestVisit = Session::get('latest_visit', null);

        return view('customer_home', compact('appointments','records','latestVisit'))->with('patient_name', $patientName);
    }

    public function showLogin()
    {
        return view('patient.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Try to authenticate with email or username
        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        
        if (\Auth::attempt([$loginField => $credentials['username'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = \Auth::user();
            
            // Check if user has a patient linked
            if ($user->patient_id) {
                Session::put('patient_id', $user->patient_id);
                Session::put('patient_name', $user->patient->first_name ?? $user->name);
                
                return redirect()->route('portal.dashboard');
            }
            
            // User doesn't have a patient record
            \Auth::logout();
            return back()->withErrors([
                'username' => 'This account is not linked to a patient record.',
            ])->withInput();
        }

        return back()->withErrors([
            'username' => 'Login failed: check credentials',
        ])->withInput();
    }

    public function dashboard()
    {
        $patientId = Session::get('patient_id');
        if (!$patientId) {
            return redirect()->route('portal.login')->withErrors(['username' => 'Please login first']);
        }

        $patient = \App\Models\Patient::find($patientId);
        $encounters = $patient ? $patient->encounters : [];

        return view('patient.dashboard', [
            'patient' => $patient ? $patient->toArray() : [],
            'encounters' => $encounters->toArray(),
        ]);
    }

    public function logout(Request $request)
    {
        \Auth::logout();
        Session::forget(['patient_id','patient_name','appointments','records','latest_visit']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('portal.login')->with('success', 'Logged out successfully');
    }

    public function submitBooking(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'patient_id' => 'nullable|string',
            'department' => 'required|string',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'required|string',
            'reason' => 'required|string',
            'insurance' => 'nullable|string',
        ]);

        // Here you would normally save to database or send to API
        // For now, just redirect with success message
        
        return redirect()->route('portal.book')->with('flash_message', 
            'Thank you! Your appointment request has been received. We will contact you within 24 hours to confirm your appointment.');
    }
}
