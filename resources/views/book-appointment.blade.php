@extends('layouts.app')

@section('title', 'Book Appointment — MediCare Hospital')

@section('content')
<div class="wrap">
  <section class="page-header">
    <div class="flex items-center gap-6">
      <img src="{{ asset('images/portrait-man-doctor-standing-team-600nw-2478537933.webp') }}" 
           alt="Team of Doctors" 
           class="w-32 h-32 rounded-full object-cover shadow-lg">
      <div>
        <h1>Book an Appointment</h1>
        <p class="lead">Schedule your visit with our healthcare professionals</p>
      </div>
    </div>
  </section>

  @if(session('flash_message'))
    <div class="alert alert-success">
      {{ session('flash_message') }}
    </div>
  @endif

  <div class="booking-container">
    <div class="card booking-form">
      <h2>Appointment Request Form</h2>
      <p class="muted">Please fill out the form below and our staff will contact you to confirm your appointment.</p>

      <form method="POST" action="{{ route('portal.book.submit') }}" class="appointment-form">
        @csrf

        <div class="form-row">
          <div class="form-group">
            <label for="first_name">First Name *</label>
            <input type="text" id="first_name" name="first_name" class="form-input" value="{{ old('first_name') }}" required>
            @error('first_name')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>

          <div class="form-group">
            <label for="last_name">Last Name *</label>
            <input type="text" id="last_name" name="last_name" class="form-input" value="{{ old('last_name') }}" required>
            @error('last_name')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required>
            @error('email')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>

          <div class="form-group">
            <label for="phone">Phone Number *</label>
            <input type="tel" id="phone" name="phone" class="form-input" value="{{ old('phone') }}" required>
            @error('phone')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div class="form-group">
          <label for="patient_id">Patient ID (if existing patient)</label>
          <input type="text" id="patient_id" name="patient_id" class="form-input" value="{{ old('patient_id') }}">
          <small class="help-text">Leave blank if you're a new patient</small>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="department">Department *</label>
            <select id="department" name="department" class="form-input" required>
              <option value="">Select a department</option>
              <option value="cardiology">Cardiology</option>
              <option value="pediatrics">Pediatrics</option>
              <option value="orthopedics">Orthopedics</option>
              <option value="dermatology">Dermatology</option>
              <option value="general">General Medicine</option>
              <option value="emergency">Emergency Care</option>
              <option value="other">Other</option>
            </select>
            @error('department')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>

          <div class="form-group">
            <label for="preferred_date">Preferred Date *</label>
            <input type="date" id="preferred_date" name="preferred_date" class="form-input" value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}" required>
            @error('preferred_date')
              <span class="error-text">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div class="form-group">
          <label for="preferred_time">Preferred Time *</label>
          <select id="preferred_time" name="preferred_time" class="form-input" required>
            <option value="">Select a time slot</option>
            <option value="morning">Morning (8:00 AM - 12:00 PM)</option>
            <option value="afternoon">Afternoon (12:00 PM - 4:00 PM)</option>
            <option value="evening">Evening (4:00 PM - 8:00 PM)</option>
          </select>
          @error('preferred_time')
            <span class="error-text">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="reason">Reason for Visit *</label>
          <textarea id="reason" name="reason" class="form-input" rows="4" required>{{ old('reason') }}</textarea>
          <small class="help-text">Please briefly describe your symptoms or reason for appointment</small>
          @error('reason')
            <span class="error-text">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="insurance">Insurance Provider</label>
          <input type="text" id="insurance" name="insurance" class="form-input" value="{{ old('insurance') }}">
          <small class="help-text">Optional - helps us prepare for your visit</small>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-primary btn-lg">Request Appointment</button>
          <a href="{{ url('/') }}" class="btn-ghost">Cancel</a>
        </div>
      </form>
    </div>

    <div class="booking-sidebar">
      <div class="card">
        <h3>What to Expect</h3>
        <ol>
          <li>Submit your appointment request</li>
          <li>Our staff will review and contact you within 24 hours</li>
          <li>We'll confirm your appointment time</li>
          <li>You'll receive a confirmation email</li>
        </ol>
      </div>

      <div class="card">
        <h3>Need Urgent Care?</h3>
        <p>For urgent medical needs, please call us directly:</p>
        <p class="phone-number">(123) 456-7890</p>
        <p class="muted">Available 24/7 for emergencies</p>
      </div>

      <div class="card">
        <h3>Office Hours</h3>
        <ul class="hours-list">
          <li><strong>Mon-Fri:</strong> 8:00 AM - 8:00 PM</li>
          <li><strong>Saturday:</strong> 9:00 AM - 5:00 PM</li>
          <li><strong>Sunday:</strong> 10:00 AM - 4:00 PM</li>
        </ul>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<style>
.page-header {
  text-align: center;
  margin-bottom: 3rem;
}

.page-header h1 {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
}

.booking-container {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 2rem;
  max-width: 1200px;
  margin: 0 auto;
}

.booking-form {
  padding: 2rem;
}

.booking-form h2 {
  margin-bottom: 0.5rem;
}

.appointment-form {
  margin-top: 2rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: #374151;
}

.form-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  font-size: 1rem;
}

.form-input:focus {
  outline: none;
  border-color: #4F46E5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

textarea.form-input {
  resize: vertical;
}

.help-text {
  display: block;
  margin-top: 0.25rem;
  font-size: 0.875rem;
  color: #6b7280;
}

.error-text {
  display: block;
  margin-top: 0.25rem;
  font-size: 0.875rem;
  color: #dc2626;
}

.form-actions {
  margin-top: 2rem;
  display: flex;
  gap: 1rem;
}

.booking-sidebar .card {
  margin-bottom: 1.5rem;
  padding: 1.5rem;
}

.booking-sidebar h3 {
  margin-bottom: 1rem;
  font-size: 1.125rem;
}

.booking-sidebar ol,
.booking-sidebar ul {
  margin-left: 1.25rem;
}

.booking-sidebar ol li,
.booking-sidebar ul li {
  margin-bottom: 0.5rem;
}

.phone-number {
  font-size: 1.5rem;
  font-weight: bold;
  color: #4F46E5;
  margin: 1rem 0;
}

.hours-list {
  list-style: none;
  margin-left: 0;
}

.hours-list li {
  padding: 0.5rem 0;
  border-bottom: 1px solid #e5e7eb;
}

.hours-list li:last-child {
  border-bottom: none;
}

.alert {
  padding: 1rem;
  margin-bottom: 2rem;
  border-radius: 0.375rem;
}

.alert-success {
  background: #d1fae5;
  border: 1px solid #6ee7b7;
  color: #065f46;
}

@media (max-width: 768px) {
  .booking-container {
    grid-template-columns: 1fr;
  }

  .form-row {
    grid-template-columns: 1fr;
  }

  .page-header h1 {
    font-size: 1.75rem;
  }
}
</style>
@endpush
@endsection
