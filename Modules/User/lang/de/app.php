<?php

return [
    "users" => [
        "users" => "Benutzer",
        "user" => "Benutzer",
        "show" => "Benutzer anzeigen",
        "create" => "Benutzer erstellen",
        "update" => "Benutzer aktualisieren",
        "delete" => "Benutzer löschen",
        "destroy" => "Benutzer zerstören",
        "created-successfully" => "Benutzer erfolgreich erstellt",
        "updated-successfully" => "Benutzer erfolgreich aktualisiert",
        "deleted-successfully" => "Benutzer erfolgreich gelöscht",
        "followed-successfully" => "Benutzer erfolgreich gefolgt",
        "unFollowed-successfully" => "Benutzer erfolgreich nicht mehr gefolgt",
        "created-failed" => "Benutzererstellung fehlgeschlagen",
        "updated-failed" => "Benutzeraktualisierung fehlgeschlagen",
        "deleted-failed" => "Benutzerlöschung fehlgeschlagen",
        "followed-failed" => "Folgen des Benutzers fehlgeschlagen",
        "unFollowed-failed" => "Nicht mehr Folgen des Benutzers fehlgeschlagen",
        "current-password-incorrect" => "Aktuelles Passwort des Benutzers ist falsch",
    ],
    "userProfiles" => [
        "userProfiles" => "Benutzerprofile",
        "role" => "Benutzerprofil",
        "show" => "Benutzerprofile anzeigen",
        "create" => "Benutzerprofil erstellen",
        "update" => "Benutzerprofil aktualisieren",
        "delete" => "Benutzerprofil löschen",
        "destroy" => "Benutzerprofil zerstören",
        "created-successfully" => "Benutzerprofil erfolgreich erstellt",
        "updated-successfully" => "Benutzerprofil erfolgreich aktualisiert",
        "deleted-successfully" => "Benutzerprofil erfolgreich gelöscht",
        "created-failed" => "Erstellung des Benutzerprofils fehlgeschlagen",
        "updated-failed" => "Aktualisierung des Benutzerprofils fehlgeschlagen",
        "deleted-failed" => "Löschung des Benutzerprofils fehlgeschlagen",
    ],

    'auth' => [
        'otp' => [
            'your_otp_code_is' => 'Ihr OTP-Code lautet : :otp',
            'otp_code_valid_for_x_minutes' => 'Dieser OTP-Code ist :minutes Minuten gültig.',
            'otp_email_subject' => 'OTP-Code',
            'ignore_message' => 'Wenn Sie diesen Code nicht angefordert haben, ignorieren Sie bitte diese E-Mail. Es sind keine weiteren Schritte erforderlich.',
            'greeting_message' => 'Hallo, ! Du hast einen OTP-Code zur Verifizierung angefordert.',
            'footer_message' => 'Diese E-Mail wurde Ihnen von :website zu Verifizierungszwecken gesendet. Wenn Sie Fragen haben, wenden Sie sich bitte an den Support.',

        ],
        'register' => [
            'success_register_message' => 'Registrierung erfolgreich, und der Verifizierungscode wurde per E-Mail gesendet.',
        ],
        'login' => [
            'invalid_email_or_password' => 'Ungültige E-Mail oder Passwort',
            'your_account_is_blocked' => 'Ihr Konto ist gesperrt',
            'your_account_is_inactive' => 'Ihr Konto ist inaktiv',
            'logged_in_successfully' => 'Erfolgreich eingeloggt',
            'logged_in_successfully_and_Verification_code_sent' => 'Erfolgreich eingeloggt und der Verifizierungscode wurde per E-Mail gesendet.',
            'logged_in_successfully_and_Verification_code_already_sent' => 'Erfolgreich eingeloggt und der Verifizierungscode wurde bereits per E-Mail gesendet.',
        ],
        'verification' => [
            'invalid_otp' => 'Ungültiger OTP',
            'valid_otp' => 'Gültiger OTP',
            'verification_failed' => 'Verifizierung fehlgeschlagen',
            'already_verified' => 'Bereits verifiziert',
            'verified_successfully' => 'Erfolgreich verifiziert',
            'cant_resend_verification_otp_code' => 'Verifizierung-OTP-Code kann nicht erneut gesendet werden',
            'verification_otp_code_resend_successfully' => 'Verifizierung-OTP-Code erfolgreich erneut gesendet',
            'already_sent_verification_otp_code' => 'Verifizierung-OTP-Code wurde bereits an Ihre E-Mail gesendet',
        ],
        'forgotPassword' => [
            'user_not_found' => 'Benutzer mit dieser E-Mail-Adresse nicht gefunden.',
            'otp_code_email_sent_successfully' => 'OTP-Code zur Passwortzurücksetzung erfolgreich gesendet',
        ],
        'resetPassword' => [
            'reset-successfully' => 'Passwort erfolgreich zurückgesetzt',
            'reset-failed' => 'Passwort konnte nicht zurückgesetzt werden. Bitte versuchen Sie es später noch einmal.',
        ],
        'logout' => [
            'logout_successfully' => 'Erfolgreich ausgeloggt.',
            'otp_code_email_sent_successfully' => 'OTP-Code zur Passwortzurücksetzung erfolgreich gesendet',
        ],
        'reset_password_otp' => [
            'subject' => 'OTP-Code zum Zurücksetzen des Passworts',
            'greeting_message' => 'Sie haben angefordert, Ihr Passwort zurückzusetzen.',
            'your_otp_code_is' => 'Ihr OTP-Code lautet: :otp',
            'otp_code_valid_for_x_minutes' => 'Dieser OTP-Code ist :minutes Minuten gültig.',
            'ignore_message' => 'Wenn Sie kein Zurücksetzen des Passworts angefordert haben, ignorieren Sie diese E-Mail bitte.',
            'footer_message' => 'Vielen Dank, dass Sie :website nutzen.',
        ],

    ]
];
