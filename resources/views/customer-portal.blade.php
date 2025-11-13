@extends('layouts.app')

@section('title', 'Customer Portal — MediCare Hospital')

@section('content')
<div class="wrap">
  <section class="hero hero-portal">
    <div class="hero-inner">
      <h1>Welcome to Your Health Portal</h1>
      <p class="lead">Manage your healthcare journey with secure, convenient online access</p>
    </div>
  </section>

  <section class="portal-features">
    <div class="grid-3">
      <div class="card feature-card">
        <div class="feature-icon">📅</div>
        <h3>Schedule Appointments</h3>
        <p>Book, reschedule, or cancel appointments online at your convenience. View available time slots and choose what works best for you.</p>
        <a href="{{ route('portal.login') }}" class="btn-primary">Get Started</a>
      </div>

      <div class="card feature-card">
        <div class="feature-icon">📋</div>
        <h3>Access Medical Records</h3>
        <p>View your complete medical history, visit summaries, lab results, and imaging reports anytime, anywhere.</p>
        <a href="{{ route('portal.login') }}" class="btn-primary">View Records</a>
      </div>

      <div class="card feature-card">
        <div class="feature-icon">💊</div>
        <h3>Manage Prescriptions</h3>
        <p>Request prescription refills, view medication lists, and receive important medication reminders.</p>
        <a href="{{ route('portal.login') }}" class="btn-primary">Manage Meds</a>
      </div>

      <div class="card feature-card">
        <div class="feature-icon">💬</div>
        <h3>Secure Messaging</h3>
        <p>Communicate directly with your healthcare team through our secure messaging system.</p>
        <a href="{{ route('portal.login') }}" class="btn-primary">Send Message</a>
      </div>

      <div class="card feature-card">
        <div class="feature-icon">💳</div>
        <h3>Pay Bills Online</h3>
        <p>View statements, make payments, and set up payment plans all from one convenient location.</p>
        <a href="{{ route('portal.login') }}" class="btn-primary">Pay Now</a>
      </div>

      <div class="card feature-card">
        <div class="feature-icon">🔔</div>
        <h3>Get Notifications</h3>
        <p>Receive appointment reminders, test result alerts, and important health updates via email or SMS.</p>
        <a href="{{ route('portal.login') }}" class="btn-primary">Set Preferences</a>
      </div>
    </div>
  </section>

  <section class="portal-cta">
    <div class="card cta-card">
      <h2>Ready to Get Started?</h2>
      <p>Access your patient portal now to take control of your healthcare journey.</p>
      <div class="cta-actions">
        <a href="{{ route('portal.login') }}" class="btn-primary btn-lg">Login to Portal</a>
        <a href="tel:+1234567890" class="btn-ghost btn-lg">Call for Help</a>
      </div>
    </div>
  </section>

  <section class="portal-faq">
    <h2>Frequently Asked Questions</h2>
    <div class="grid-2">
      <div class="card">
        <h3>How do I register for the patient portal?</h3>
        <p>Contact our office at (123) 456-7890 or visit us in person. We'll verify your identity and provide you with login credentials.</p>
      </div>

      <div class="card">
        <h3>Is my information secure?</h3>
        <p>Yes! Our portal uses bank-level encryption and is fully HIPAA compliant. Your health information is protected with the highest security standards.</p>
      </div>

      <div class="card">
        <h3>Can I access the portal on my mobile device?</h3>
        <p>Absolutely! Our patient portal is fully responsive and works on all devices including smartphones and tablets.</p>
      </div>

      <div class="card">
        <h3>What if I forget my password?</h3>
        <p>Use the "Forgot Password" link on the login page, or contact our support team at support@medicare-hospital.com for assistance.</p>
      </div>

      <div class="card">
        <h3>Can family members access my portal?</h3>
        <p>You can grant proxy access to family members or caregivers. Contact our office to set up authorized access.</p>
      </div>

      <div class="card">
        <h3>How quickly are test results posted?</h3>
        <p>Most test results are available within 24-48 hours. You'll receive a notification when new results are ready to view.</p>
      </div>
    </div>
  </section>
</div>

@push('scripts')
<style>
.hero-portal {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 4rem 2rem;
  text-align: center;
  margin-bottom: 3rem;
}

.hero-portal h1 {
  font-size: 2.5rem;
  margin-bottom: 1rem;
}

.portal-features {
  margin-bottom: 4rem;
}

.feature-card {
  text-align: center;
  padding: 2rem;
}

.feature-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.feature-card h3 {
  margin-bottom: 1rem;
  font-size: 1.25rem;
}

.feature-card p {
  margin-bottom: 1.5rem;
  color: #6b7280;
}

.portal-cta {
  margin-bottom: 4rem;
}

.cta-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  text-align: center;
  padding: 3rem 2rem;
}

.cta-card h2 {
  font-size: 2rem;
  margin-bottom: 1rem;
}

.cta-card p {
  font-size: 1.125rem;
  margin-bottom: 2rem;
  opacity: 0.9;
}

.cta-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}

.portal-faq {
  margin-bottom: 4rem;
}

.portal-faq h2 {
  text-align: center;
  margin-bottom: 2rem;
  font-size: 2rem;
}

.portal-faq .card {
  padding: 1.5rem;
}

.portal-faq h3 {
  margin-bottom: 0.75rem;
  font-size: 1.125rem;
  color: #1f2937;
}

.portal-faq p {
  color: #6b7280;
  line-height: 1.6;
}

.grid-2 {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
}

@media (max-width: 768px) {
  .hero-portal h1 {
    font-size: 1.75rem;
  }
  
  .cta-actions {
    flex-direction: column;
  }
}
</style>
@endpush
@endsection
