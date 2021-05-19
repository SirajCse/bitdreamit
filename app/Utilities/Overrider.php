<?php

namespace App\Utilities;

class Overrider
{

    public static function load($type)
    {
        $method = 'load' . ucfirst($type);
        static::$method();
    }

    protected static function loadSettings()
    {
        // Timezone
        config(['app.timezone' => get_static_option('timezone')]);

        // Email
        $email_protocol = get_static_option('mail_type');
        config(['mail.mailer' => $email_protocol]);
        config(['mail.from.name' => get_static_option('from_name')]);
        config(['mail.from.address' => get_static_option('from_email')]);

        if ($email_protocol == 'smtp') {
            config(['mail.host' => get_static_option('smtp_host')]);
            config(['mail.port' => get_static_option('smtp_port')]);
            config(['mail.username' => get_static_option('smtp_username')]);
            config(['mail.password' => get_static_option('smtp_password')]);
            config(['mail.encryption' => get_static_option('smtp_encryption')]);
        }


    }

	protected static function loadServiceSettings()
    {
		//Set Google Login Credentials
		config(['services.google' => [
				'client_id' => get_static_option('GOOGLE_CLIENT_ID'),
				'client_secret' => get_static_option('GOOGLE_CLIENT_SECRET'),
				'redirect' => url('google/callback'),
			]
		]);
	}

}
