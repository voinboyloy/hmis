@extends('layouts.app')

@section('title', 'About Us — MediCare Hospital')

@section('content')
<div class="wrap">
  <section class="page-header">
    <h1>About MediCare Hospital</h1>
    <p class="lead">Excellence in Healthcare Since 1985</p>
  </section>

  <section class="about-intro">
    <div class="card">
      <h2>Our Mission</h2>
      <p class="large-text">To provide compassionate, high-quality healthcare that improves the lives of our patients and strengthens our community.</p>
    </div>
  </section>

  <section class="about-content">
    <div class="content-grid">
      <div class="card">
        <h3>Our Story</h3>
        <p>Founded in 1985, MediCare Hospital has been serving the community for over 35 years. What started as a small clinic has grown into a comprehensive healthcare facility, equipped with state-of-the-art technology and staffed by dedicated healthcare professionals.</p>
        <p>Throughout our history, we've remained committed to our founding principle: every person deserves access to excellent, compassionate healthcare regardless of their background or circumstances.</p>
      </div>

      <div class="card">
        <h3>Our Values</h3>
        <ul class="values-list">
          <li><strong>Compassion:</strong> We treat every patient with empathy, dignity, and respect</li>
          <li><strong>Excellence:</strong> We strive for the highest standards in medical care</li>
          <li><strong>Innovation:</strong> We embrace new technologies and best practices</li>
          <li><strong>Integrity:</strong> We maintain ethical standards in all our interactions</li>
          <li><strong>Collaboration:</strong> We work as a team to serve our patients</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="about-stats">
    <h2>By the Numbers</h2>
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">35+</div>
        <div class="stat-label">Years of Service</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">150+</div>
        <div class="stat-label">Healthcare Professionals</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">50,000+</div>
        <div class="stat-label">Patients Served Annually</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">24/7</div>
        <div class="stat-label">Emergency Care</div>
      </div>
    </div>
  </section>

  <section class="about-services">
    <h2>Our Services</h2>
    <div class="services-grid">
      <div class="card">
        <h3>Primary Care</h3>
        <p>Comprehensive family medicine, preventive care, and health screenings for all ages.</p>
      </div>
      <div class="card">
        <h3>Specialty Care</h3>
        <p>Expert care in cardiology, orthopedics, pediatrics, dermatology, and more.</p>
      </div>
      <div class="card">
        <h3>Emergency Services</h3>
        <p>24/7 emergency department staffed by experienced ER physicians and nurses.</p>
      </div>
      <div class="card">
        <h3>Diagnostic Services</h3>
        <p>Advanced imaging, laboratory services, and diagnostic procedures.</p>
      </div>
      <div class="card">
        <h3>Surgical Services</h3>
        <p>Modern operating rooms for both routine and complex surgical procedures.</p>
      </div>
      <div class="card">
        <h3>Patient Portal</h3>
        <p>Secure online access to your medical records, test results, and appointments.</p>
      </div>
    </div>
  </section>

  <section class="about-accreditation">
    <div class="card">
      <h3>Accreditation & Certifications</h3>
      <p>MediCare Hospital is accredited by leading healthcare organizations and maintains the highest standards of patient safety and quality care. Our commitment to excellence is reflected in our certifications and awards.</p>
      <ul>
        <li>Joint Commission Accredited</li>
        <li>American College of Cardiology Accreditation</li>
        <li>Level II Trauma Center Designation</li>
        <li>Patient Safety Excellence Award</li>
      </ul>
    </div>
  </section>

  <section class="about-contact">
    <h2>Visit Us</h2>
    <div class="contact-grid">
      <div class="card">
        <h3>Main Hospital</h3>
        <p>
          123 Medical Center Drive<br>
          Your City, ST 12345
        </p>
        <p><strong>Phone:</strong> (123) 456-7890</p>
        <p><strong>Fax:</strong> (123) 456-7891</p>
      </div>
      <div class="card">
        <h3>Hours</h3>
        <p><strong>Emergency Department:</strong> 24/7</p>
        <p><strong>Outpatient Services:</strong><br>
        Monday-Friday: 8:00 AM - 8:00 PM<br>
        Saturday: 9:00 AM - 5:00 PM<br>
        Sunday: 10:00 AM - 4:00 PM</p>
      </div>
    </div>
  </section>

  <section class="about-cta">
    <div class="card cta-card">
      <h2>Ready to Experience Quality Healthcare?</h2>
      <p>Join thousands of patients who trust MediCare Hospital for their healthcare needs.</p>
      <div class="cta-actions">
        <a href="{{ route('portal.book') }}" class="btn-primary btn-lg">Book an Appointment</a>
        <a href="{{ route('portal.login') }}" class="btn-ghost btn-lg">Patient Portal</a>
      </div>
    </div>
  </section>
</div>

@push('scripts')
<style>
.page-header {
  text-align: center;
  margin-bottom: 3rem;
  padding: 2rem 0;
}

.page-header h1 {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
}

.about-intro {
  margin-bottom: 3rem;
}

.about-intro .card {
  text-align: center;
  padding: 3rem 2rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
}

.about-intro h2 {
  font-size: 2rem;
  margin-bottom: 1rem;
}

.large-text {
  font-size: 1.25rem;
  line-height: 1.8;
}

.about-content {
  margin-bottom: 4rem;
}

.content-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
}

.content-grid .card {
  padding: 2rem;
}

.values-list {
  list-style: none;
  padding: 0;
}

.values-list li {
  margin-bottom: 1rem;
  padding-left: 1.5rem;
  position: relative;
}

.values-list li::before {
  content: "✓";
  position: absolute;
  left: 0;
  color: #4F46E5;
  font-weight: bold;
}

.about-stats {
  margin-bottom: 4rem;
  text-align: center;
}

.about-stats h2 {
  font-size: 2rem;
  margin-bottom: 2rem;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
}

.stat-card {
  padding: 2rem;
  background: white;
  border-radius: 0.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.stat-number {
  font-size: 3rem;
  font-weight: bold;
  color: #4F46E5;
  margin-bottom: 0.5rem;
}

.stat-label {
  font-size: 1rem;
  color: #6b7280;
}

.about-services {
  margin-bottom: 4rem;
}

.about-services h2 {
  text-align: center;
  font-size: 2rem;
  margin-bottom: 2rem;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}

.services-grid .card {
  padding: 1.5rem;
}

.services-grid h3 {
  margin-bottom: 0.75rem;
  color: #1f2937;
}

.about-accreditation {
  margin-bottom: 4rem;
}

.about-accreditation .card {
  padding: 2rem;
}

.about-accreditation ul {
  margin-top: 1rem;
  margin-left: 2rem;
}

.about-accreditation li {
  margin-bottom: 0.5rem;
}

.about-contact {
  margin-bottom: 4rem;
}

.about-contact h2 {
  text-align: center;
  font-size: 2rem;
  margin-bottom: 2rem;
}

.contact-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
}

.contact-grid .card {
  padding: 2rem;
}

.about-cta .cta-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  text-align: center;
  padding: 3rem 2rem;
}

.about-cta h2 {
  font-size: 2rem;
  margin-bottom: 1rem;
}

.about-cta p {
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

@media (max-width: 768px) {
  .page-header h1 {
    font-size: 1.75rem;
  }

  .stat-number {
    font-size: 2rem;
  }

  .cta-actions {
    flex-direction: column;
  }
}
</style>
@endpush
@endsection
