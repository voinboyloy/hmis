@extends('layouts.app')

@section('title', 'Patient Portal Login — MediCare Hospital')

@section('content')
<div class="wrap">
  <section class="auth-card">
    <div class="card auth-form">
      <div class="auth-header">
        <h1>Patient Portal Login</h1>
        <p class="muted">Access your medical records, appointments, and test results</p>
      </div>

      @if(session('flash_message'))
        <div class="alert alert-info">
          {{ session('flash_message') }}
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-error">
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('portal.login.post') }}">
        @csrf

        <div class="form-group">
          <label for="identifier">Patient ID or Email</label>
          <input 
            type="text" 
            id="identifier" 
            name="identifier" 
            class="form-input" 
            value="{{ old('identifier') }}" 
            required 
            autofocus
            placeholder="Enter your Patient ID or email address"
          >
          @error('identifier')
            <span class="error-text">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            class="form-input" 
            required
            placeholder="Enter your password"
          >
          @error('password')
            <span class="error-text">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group checkbox-group">
          <label class="checkbox-label">
            <input type="checkbox" name="remember" id="remember">
            <span>Remember me</span>
          </label>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-primary btn-block">Log In to Portal</button>
        </div>
      </form>

      <div class="auth-footer">
        <p><a href="#" class="link">Forgot your password?</a></p>
        <p class="muted">Don't have portal access? Contact our office at <strong>(123) 456-7890</strong></p>
      </div>
    </div>

    <div class="card auth-info">
      <h3>Need Help?</h3>
      <p>If you're having trouble accessing the patient portal or need to register, please contact our support team:</p>
      <ul>
        <li><strong>Phone:</strong> (123) 456-7890</li>
        <li><strong>Email:</strong> support@medicare-hospital.com</li>
        <li><strong>Hours:</strong> Monday-Friday, 8AM-6PM</li>
      </ul>

      <h3 class="mt-6">Portal Features</h3>
      <ul>
        <li>View medical records and visit summaries</li>
        <li>Access lab results and imaging reports</li>
        <li>Schedule and manage appointments</li>
        <li>Request prescription refills</li>
        <li>Secure messaging with your care team</li>
        <li>Pay bills online</li>
      </ul>
    </div>
  </section>
</div>

@push('scripts')
<style>
.auth-card {
  max-width: 1000px;
  margin: 4rem auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
}

.auth-form {
  padding: 2rem;
}

.auth-header {
  margin-bottom: 2rem;
  text-align: center;
}

.auth-header h1 {
  margin-bottom: 0.5rem;
  font-size: 1.75rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.form-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #ddd;
  border-radius: 0.375rem;
  font-size: 1rem;
}

.form-input:focus {
  outline: none;
  border-color: #4F46E5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.checkbox-group {
  margin-bottom: 1rem;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
}

.checkbox-label input[type="checkbox"] {
  width: 1rem;
  height: 1rem;
}

.form-actions {
  margin-top: 1.5rem;
}

.btn-block {
  width: 100%;
}

.auth-footer {
  margin-top: 1.5rem;
  text-align: center;
  border-top: 1px solid #e5e7eb;
  padding-top: 1.5rem;
}

.auth-footer p {
  margin-bottom: 0.5rem;
}

.auth-info {
  padding: 2rem;
  background: #f9fafb;
}

.auth-info h3 {
  margin-bottom: 1rem;
  font-size: 1.25rem;
}

.auth-info ul {
  margin-left: 1.5rem;
  margin-bottom: 1rem;
}

.auth-info ul li {
  margin-bottom: 0.5rem;
}

.alert {
  padding: 1rem;
  margin-bottom: 1.5rem;
  border-radius: 0.375rem;
}

.alert-info {
  background: #dbeafe;
  border: 1px solid #93c5fd;
  color: #1e40af;
}

.alert-error {
  background: #fee2e2;
  border: 1px solid #fca5a5;
  color: #991b1b;
}

.alert ul {
  margin: 0;
  padding-left: 1.5rem;
}

.error-text {
  color: #dc2626;
  font-size: 0.875rem;
  margin-top: 0.25rem;
  display: block;
}

@media (max-width: 768px) {
  .auth-card {
    grid-template-columns: 1fr;
  }
}
</style>
@endpush
@endsection
