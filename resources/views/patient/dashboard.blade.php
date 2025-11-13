@extends('layouts.app')

@section('title', 'Patient Dashboard')

@section('content')
<div class="wrap">
  <div class="flex items-center gap-4 mb-6">
    <img src="{{ asset('images/portrait-man-doctor-standing-team-600nw-2478537933.webp') }}" 
         alt="Team of Doctors" 
         class="w-24 h-24 rounded-lg object-cover shadow-md">
    <h1>Patient Dashboard</h1>
  </div>

  <section class="card">
    <h2>Your Profile</h2>
    <p>Name: {{ $patient['first_name'] ?? '-' }} {{ $patient['last_name'] ?? '' }}</p>
    <p>DOB: {{ isset($patient['date_of_birth']) ? \Carbon\Carbon::parse($patient['date_of_birth'])->format('M d, Y') : '-' }}</p>
    <p>Phone: {{ $patient['phone_number'] ?? '-' }}</p>
    <p>Address: {{ $patient['address'] ?? '-' }}</p>
  </section>

  <section class="card mt-6">
    <h2>Encounters</h2>
    @if(!empty($encounters))
      <ul>
        @foreach($encounters as $e)
          <li>{{ $e['encounter_date'] ?? ($e['date'] ?? ($e['encountered_at'] ?? ($e['created_at'] ?? '-'))) }} — {{ $e['notes'] ?? '' }}</li>
        @endforeach
      </ul>
    @else
      <p class="muted">No encounters found.</p>
    @endif
  </section>
</div>
@endsection
