@extends('layouts.app')

@section('title', 'Terms of Service — MediCare Hospital')

@section('content')
<div class="wrap content-page">
  <article class="card prose">
    <h1>Terms of Service</h1>
    <p class="lead">Please read these Terms of Service carefully before using our services.</p>

    <section>
      <h2>Acceptance of Terms</h2>
      <p>By accessing and using MediCare Hospital's services, including our website and patient portal, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
    </section>

    <section>
      <h2>Patient Portal Access</h2>
      <p>Access to our patient portal is provided to registered patients for the purpose of:</p>
      <ul>
        <li>Viewing medical records and test results</li>
        <li>Scheduling and managing appointments</li>
        <li>Communicating with healthcare providers</li>
        <li>Managing prescriptions and treatment plans</li>
      </ul>
      <p>You are responsible for maintaining the confidentiality of your login credentials and for all activities that occur under your account.</p>
    </section>

    <section>
      <h2>Medical Services</h2>
      <p>MediCare Hospital provides medical services in accordance with applicable healthcare standards and regulations. Our services are intended to:</p>
      <ul>
        <li>Diagnose, treat, and prevent medical conditions</li>
        <li>Provide emergency and urgent care</li>
        <li>Offer specialized medical consultations</li>
        <li>Conduct medical procedures and surgeries as needed</li>
      </ul>
      <p>All medical services are provided by licensed healthcare professionals.</p>
    </section>

    <section>
      <h2>Appointment Policy</h2>
      <p><strong>Scheduling:</strong> Appointments can be scheduled through our patient portal, by phone, or in person.</p>
      <p><strong>Cancellations:</strong> Please provide at least 24 hours notice if you need to cancel or reschedule an appointment. Failure to do so may result in a cancellation fee.</p>
      <p><strong>No-Shows:</strong> Repeated no-shows without prior notice may affect your ability to schedule future appointments.</p>
    </section>

    <section>
      <h2>Payment and Billing</h2>
      <p>Payment is expected at the time of service unless other arrangements have been made. We accept:</p>
      <ul>
        <li>Most major insurance plans</li>
        <li>Cash, check, and credit/debit cards</li>
        <li>Health Savings Accounts (HSA) and Flexible Spending Accounts (FSA)</li>
      </ul>
      <p>You are responsible for any co-pays, deductibles, or services not covered by your insurance.</p>
    </section>

    <section>
      <h2>Medical Records</h2>
      <p>Medical records are the property of MediCare Hospital but the information belongs to you. You have the right to access, review, and request copies of your medical records in accordance with HIPAA regulations.</p>
      <p>Requests for medical records must be submitted in writing and may be subject to reasonable copying fees.</p>
    </section>

    <section>
      <h2>Patient Responsibilities</h2>
      <p>As a patient, you are expected to:</p>
      <ul>
        <li>Provide accurate and complete medical history</li>
        <li>Follow treatment plans and instructions from your healthcare providers</li>
        <li>Ask questions if you don't understand your care or treatment</li>
        <li>Treat staff, providers, and other patients with respect</li>
        <li>Comply with hospital policies and procedures</li>
      </ul>
    </section>

    <section>
      <h2>Limitation of Liability</h2>
      <p>While we strive to provide the highest quality of care, MediCare Hospital and its healthcare providers shall not be liable for any indirect, incidental, or consequential damages arising from the use of our services, except as required by law.</p>
    </section>

    <section>
      <h2>Website and Portal Use</h2>
      <p>You agree not to:</p>
      <ul>
        <li>Misuse our website or patient portal</li>
        <li>Attempt to gain unauthorized access to our systems</li>
        <li>Share your login credentials with others</li>
        <li>Use the portal for any unlawful purpose</li>
        <li>Transmit viruses or malicious code</li>
      </ul>
    </section>

    <section>
      <h2>Emergency Services</h2>
      <p><strong>Important:</strong> If you are experiencing a medical emergency, call 911 immediately or go to the nearest emergency room. The patient portal and website are not intended for emergency medical situations.</p>
    </section>

    <section>
      <h2>Changes to Terms</h2>
      <p>We reserve the right to modify these Terms of Service at any time. Changes will be effective immediately upon posting to our website. Your continued use of our services after changes are posted constitutes acceptance of the modified terms.</p>
      <p><strong>Last Updated:</strong> {{ date('F d, Y') }}</p>
    </section>

    <section>
      <h2>Governing Law</h2>
      <p>These Terms of Service are governed by and construed in accordance with the laws of the jurisdiction in which MediCare Hospital operates, without regard to its conflict of law provisions.</p>
    </section>

    <section>
      <h2>Contact Information</h2>
      <p>If you have questions about these Terms of Service, please contact us:</p>
      <p>
        <strong>MediCare Hospital</strong><br>
        Email: info@medicare-hospital.com<br>
        Phone: (123) 456-7890<br>
        Address: 123 Medical Center Drive, Your City, ST 12345
      </p>
    </section>
  </article>
</div>
@endsection
