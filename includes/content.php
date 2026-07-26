<?php

declare(strict_types=1);

/**
 * Static content definitions for public-facing pages.
 */

return [
    'stats' => [
        ['value' => '18+', 'label' => 'Years of Service'],
        ['value' => '42', 'label' => 'Specialist Physicians'],
        ['value' => '12K+', 'label' => 'Patients Served Annually'],
        ['value' => '98%', 'label' => 'Patient Satisfaction'],
    ],

    'services' => [
        [
            'icon' => 'stethoscope',
            'title' => 'General Consultation',
            'description' => 'Comprehensive outpatient visits with full medical history, diagnosis, and treatment planning.',
        ],
        [
            'icon' => 'activity',
            'title' => 'Preventive Care',
            'description' => 'Annual physicals, health screenings, vaccinations, and chronic disease monitoring programs.',
        ],
        [
            'icon' => 'flask',
            'title' => 'Diagnostic Laboratory',
            'description' => 'On-site blood work, urinalysis, imaging coordination, and same-day result delivery to your portal.',
        ],
        [
            'icon' => 'pill',
            'title' => 'In-House Pharmacy',
            'description' => 'Electronic prescription verification, medication counseling, and ready-for-pickup notifications.',
        ],
        [
            'icon' => 'clipboard',
            'title' => 'Specialist Referrals',
            'description' => 'Coordinated referrals to cardiology, pediatrics, OB-GYN, and other affiliated specialists.',
        ],
        [
            'icon' => 'credit-card',
            'title' => 'Billing & Insurance',
            'description' => 'Transparent billing, HMO processing, installment options, and digital receipt access.',
        ],
    ],

    'journey' => [
        [
            'step' => '01',
            'role' => 'Patient',
            'title' => 'Register & Book',
            'description' => 'Create your patient account online, verify your identity, and schedule an appointment based on real-time doctor availability.',
        ],
        [
            'step' => '02',
            'role' => 'Reception',
            'title' => 'Check-In',
            'description' => 'Arrive at the clinic, confirm your appointment at reception, and receive your queue number and visit summary.',
        ],
        [
            'step' => '03',
            'role' => 'Nursing',
            'title' => 'Vitals & Triage',
            'description' => 'A nurse records blood pressure, heart rate, temperature, and preliminary notes before your consultation.',
        ],
        [
            'step' => '04',
            'role' => 'Physician',
            'title' => 'Consultation',
            'description' => 'Your doctor reviews your history, performs examination, documents diagnosis, and orders labs or prescriptions as needed.',
        ],
        [
            'step' => '05',
            'role' => 'Laboratory',
            'title' => 'Diagnostics',
            'description' => 'If tests are ordered, samples are collected on-site and results are uploaded directly to your electronic medical record.',
        ],
        [
            'step' => '06',
            'role' => 'Pharmacy',
            'title' => 'Medication Dispensing',
            'description' => 'Prescriptions are verified by a licensed pharmacist, dispensed with instructions, and marked complete in your record.',
        ],
        [
            'step' => '07',
            'role' => 'Cashier',
            'title' => 'Billing & Discharge',
            'description' => 'Final charges are computed, payments processed, receipts issued, and follow-up appointments scheduled before discharge.',
        ],
        [
            'step' => '08',
            'role' => 'Patient Portal',
            'title' => 'Follow-Up Care',
            'description' => 'Access visit summaries, lab results, prescriptions, and billing history anytime through your secure patient portal.',
        ],
    ],

    'departments' => [
        [
            'name' => 'Outpatient Clinic',
            'lead' => 'Dr. Elena Santos',
            'description' => 'Primary care consultations, follow-up visits, and chronic disease management for adult and pediatric patients.',
            'hours' => 'Mon–Sat, 7:00 AM – 6:00 PM',
        ],
        [
            'name' => 'Nursing Station',
            'lead' => 'RN Maria Cruz',
            'description' => 'Vital signs monitoring, wound care, injection administration, and pre-consultation patient preparation.',
            'hours' => 'Mon–Sat, 7:00 AM – 8:00 PM',
        ],
        [
            'name' => 'Clinical Laboratory',
            'lead' => 'MedTech James Lim',
            'description' => 'Hematology, chemistry panels, microbiology, and rapid diagnostic testing with integrated EMR reporting.',
            'hours' => 'Mon–Sat, 6:30 AM – 5:00 PM',
        ],
        [
            'name' => 'Pharmacy',
            'lead' => 'RPh Ana Reyes',
            'description' => 'Prescription validation, drug interaction checks, patient counseling, and inventory-managed dispensing.',
            'hours' => 'Mon–Sat, 8:00 AM – 7:00 PM',
        ],
        [
            'name' => 'Billing & Cashier',
            'lead' => 'Finance Head Carlo Mendoza',
            'description' => 'Consultation fees, procedure charges, HMO claims, payment processing, and official receipt generation.',
            'hours' => 'Mon–Sat, 8:00 AM – 8:00 PM',
        ],
        [
            'name' => 'Administration',
            'lead' => 'Clinic Director Patricia Go',
            'description' => 'Staff scheduling, system configuration, audit compliance, reporting, and clinic-wide operations oversight.',
            'hours' => 'Mon–Fri, 8:00 AM – 5:00 PM',
        ],
    ],

    'doctors' => [
        ['initials' => 'ES', 'name' => 'Dr. Elena Santos', 'specialty' => 'Internal Medicine', 'bio' => '15 years in outpatient care with focus on hypertension, diabetes, and preventive health.'],
        ['initials' => 'MR', 'name' => 'Dr. Miguel Rivera', 'specialty' => 'Family Medicine', 'bio' => 'Provides comprehensive primary care for families, from pediatric wellness to geriatric management.'],
        ['initials' => 'LT', 'name' => 'Dr. Lisa Tan', 'specialty' => 'Pediatrics', 'bio' => 'Specializes in child development, immunization schedules, and adolescent health counseling.'],
        ['initials' => 'DK', 'name' => 'Dr. David Kim', 'specialty' => 'Cardiology', 'bio' => 'Consultant cardiologist for ECG interpretation, risk assessment, and cardiac rehabilitation planning.'],
        ['initials' => 'SF', 'name' => 'Dr. Sofia Fernandez', 'specialty' => 'OB-GYN', 'bio' => 'Women\'s health services including prenatal care, reproductive health, and routine screenings.'],
        ['initials' => 'AN', 'name' => 'Dr. Adrian Ng', 'specialty' => 'General Surgery', 'bio' => 'Minor surgical procedures, pre-operative assessment, and post-operative follow-up coordination.'],
    ],

    'testimonials' => [
        [
            'initials' => 'JC',
            'name' => 'Jennifer Castillo',
            'role' => 'Patient since 2019',
            'quote' => 'Booking online and seeing my lab results the same day changed how I manage my health. Everything feels connected and professional.',
        ],
        [
            'initials' => 'RP',
            'name' => 'Ramon Pascual',
            'role' => 'Corporate HMO Member',
            'quote' => 'From reception to pharmacy, each department knew exactly where I was in my visit. No repeated questions, no confusion.',
        ],
        [
            'initials' => 'AL',
            'name' => 'Angela Lopez',
            'role' => 'Parent & Caregiver',
            'quote' => 'Managing appointments for my parents and children in one portal saves so much time. The staff are attentive and organized.',
        ],
    ],

    'faqs' => [
        [
            'question' => 'How do I book my first appointment?',
            'answer' => 'Register for a patient account, complete your profile with valid ID details, then select a department, physician, and available time slot. You will receive a confirmation email and SMS reminder.',
        ],
        [
            'question' => 'What should I bring on my visit day?',
            'answer' => 'Please bring a valid government-issued ID, your HMO or insurance card if applicable, a list of current medications, and any prior medical records relevant to your visit.',
        ],
        [
            'question' => 'How quickly will lab results be available?',
            'answer' => 'Routine laboratory results are typically uploaded within 4–6 hours. Specialized tests may take 24–48 hours. Results appear in your patient portal as soon as they are verified.',
        ],
        [
            'question' => 'Can I view my prescriptions and billing online?',
            'answer' => 'Yes. After each visit, prescriptions, visit summaries, itemized billing, and official receipts are accessible through your secure patient dashboard.',
        ],
        [
            'question' => 'Which insurance providers do you accept?',
            'answer' => 'MediCore accepts major HMO providers including Maxicare, Intellicare, Medicard, and PhilCare. Present your card at reception during check-in for verification.',
        ],
        [
            'question' => 'Is there parking available at the clinic?',
            'answer' => 'Validated parking is available at the building basement levels B1 and B2. Present your parking ticket at reception before discharge for validation.',
        ],
    ],
];
