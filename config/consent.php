<?php

/**
 * Patient consent wording, centralised so legal/compliance updates only
 * touch one file. Each change should also bump the consent_type string
 * (suffix with a version e.g. v2) so prior consents remain attributable
 * to the exact wording the patient saw.
 */
return [
    'medical_treatment_and_gp' => env(
        'CONSENT_MEDICAL_TREATMENT_AND_GP',
        'I confirm my medical info is accurate and I consent to treatment and to notify my GP if required.'
    ),
];
