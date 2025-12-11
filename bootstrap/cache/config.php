<?php return array (
  'app' => 
  array (
    'name' => 'Laravel',
    'env' => 'production',
    'debug' => false,
    'url' => 'http://localhost',
    'asset_url' => '/',
    'timezone' => 'UTC',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'key' => NULL,
    'cipher' => 'AES-256-CBC',
    'maintenance' => 
    array (
      'driver' => 'file',
    ),
    'providers' => 
    array (
      0 => 'Illuminate\\Auth\\AuthServiceProvider',
      1 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      2 => 'Illuminate\\Bus\\BusServiceProvider',
      3 => 'Illuminate\\Cache\\CacheServiceProvider',
      4 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      5 => 'Illuminate\\Cookie\\CookieServiceProvider',
      6 => 'Illuminate\\Database\\DatabaseServiceProvider',
      7 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      8 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      9 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      10 => 'Illuminate\\Hashing\\HashServiceProvider',
      11 => 'Illuminate\\Mail\\MailServiceProvider',
      12 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      13 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      14 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      15 => 'Illuminate\\Queue\\QueueServiceProvider',
      16 => 'Illuminate\\Redis\\RedisServiceProvider',
      17 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      18 => 'Illuminate\\Session\\SessionServiceProvider',
      19 => 'Illuminate\\Translation\\TranslationServiceProvider',
      20 => 'Illuminate\\Validation\\ValidationServiceProvider',
      21 => 'Illuminate\\View\\ViewServiceProvider',
      22 => 'App\\Providers\\ViewComposerServiceProvider',
      23 => 'App\\Providers\\AppServiceProvider',
      24 => 'App\\Providers\\AuthServiceProvider',
      25 => 'App\\Providers\\EventServiceProvider',
      26 => 'App\\Providers\\RouteServiceProvider',
      27 => 'App\\Providers\\InstallerServiceProvider',
      28 => 'MongoDB\\Laravel\\MongoDBServiceProvider',
    ),
    'demo_mode' => false,
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Arr' => 'Illuminate\\Support\\Arr',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'Date' => 'Illuminate\\Support\\Facades\\Date',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Http' => 'Illuminate\\Support\\Facades\\Http',
      'Js' => 'Illuminate\\Support\\Js',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Number' => 'Illuminate\\Support\\Number',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Process' => 'Illuminate\\Support\\Facades\\Process',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'RateLimiter' => 'Illuminate\\Support\\Facades\\RateLimiter',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'Str' => 'Illuminate\\Support\\Str',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'Vite' => 'Illuminate\\Support\\Facades\\Vite',
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'api' => 
      array (
        'driver' => 'token',
        'provider' => 'users',
        'hash' => false,
      ),
      'appUser' => 
      array (
        'driver' => 'session',
        'provider' => 'appUser',
      ),
      'sanctum' => 
      array (
        'driver' => 'sanctum',
        'provider' => NULL,
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\User',
      ),
      'appUser' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\Models\\AppUser',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
      ),
      'appUser' => 
      array (
        'provider' => 'appUser',
        'table' => 'password_resets',
        'expire' => 60,
        'throttle' => 60,
      ),
    ),
  ),
  'broadcasting' => 
  array (
    'default' => 'null',
    'connections' => 
    array (
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => NULL,
        'secret' => NULL,
        'app_id' => NULL,
        'options' => 
        array (
          'host' => 'api-mt1.pusher.com',
          'port' => 443,
          'scheme' => 'https',
          'encrypted' => true,
          'useTLS' => true,
        ),
        'client_options' => 
        array (
        ),
      ),
      'ably' => 
      array (
        'driver' => 'ably',
        'key' => NULL,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'array' => 
      array (
        'driver' => 'array',
        'serialize' => false,
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
        'lock_connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/framework/cache/data',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'cache',
        'lock_connection' => 'default',
      ),
      'dynamodb' => 
      array (
        'driver' => 'dynamodb',
        'key' => NULL,
        'secret' => NULL,
        'region' => 'us-east-1',
        'table' => 'cache',
        'endpoint' => NULL,
      ),
      'octane' => 
      array (
        'driver' => 'octane',
      ),
    ),
    'prefix' => 'laravel_cache_',
  ),
  'cors' => 
  array (
    'paths' => 
    array (
      0 => 'api/*',
      1 => 'sanctum/csrf-cookie',
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => false,
  ),
  'countries' => 
  array (
    0 => 
    array (
      'code' => 'AF',
      'name' => 'Afghanistan',
      'dial_code' => '+93',
    ),
    1 => 
    array (
      'code' => 'AL',
      'name' => 'Albania',
      'dial_code' => '+355',
    ),
    2 => 
    array (
      'code' => 'DZ',
      'name' => 'Algeria',
      'dial_code' => '+213',
    ),
    3 => 
    array (
      'code' => 'AS',
      'name' => 'American Samoa',
      'dial_code' => '+1',
    ),
    4 => 
    array (
      'code' => 'AD',
      'name' => 'Andorra',
      'dial_code' => '+376',
    ),
    5 => 
    array (
      'code' => 'AO',
      'name' => 'Angola',
      'dial_code' => '+244',
    ),
    6 => 
    array (
      'code' => 'AI',
      'name' => 'Anguilla',
      'dial_code' => '+1',
    ),
    7 => 
    array (
      'code' => 'AG',
      'name' => 'Antigua and Barbuda',
      'dial_code' => '+1',
    ),
    8 => 
    array (
      'code' => 'AR',
      'name' => 'Argentina',
      'dial_code' => '+54',
    ),
    9 => 
    array (
      'code' => 'AM',
      'name' => 'Armenia',
      'dial_code' => '+374',
    ),
    10 => 
    array (
      'code' => 'AU',
      'name' => 'Australia',
      'dial_code' => '+61',
    ),
    11 => 
    array (
      'code' => 'AT',
      'name' => 'Austria',
      'dial_code' => '+43',
    ),
    12 => 
    array (
      'code' => 'AZ',
      'name' => 'Azerbaijan',
      'dial_code' => '+994',
    ),
    13 => 
    array (
      'code' => 'BS',
      'name' => 'Bahamas',
      'dial_code' => '+1',
    ),
    14 => 
    array (
      'code' => 'BH',
      'name' => 'Bahrain',
      'dial_code' => '+973',
    ),
    15 => 
    array (
      'code' => 'BD',
      'name' => 'Bangladesh',
      'dial_code' => '+880',
    ),
    16 => 
    array (
      'code' => 'BB',
      'name' => 'Barbados',
      'dial_code' => '+1',
    ),
    17 => 
    array (
      'code' => 'BY',
      'name' => 'Belarus',
      'dial_code' => '+375',
    ),
    18 => 
    array (
      'code' => 'BE',
      'name' => 'Belgium',
      'dial_code' => '+32',
    ),
    19 => 
    array (
      'code' => 'BZ',
      'name' => 'Belize',
      'dial_code' => '+501',
    ),
    20 => 
    array (
      'code' => 'BJ',
      'name' => 'Benin',
      'dial_code' => '+229',
    ),
    21 => 
    array (
      'code' => 'BM',
      'name' => 'Bermuda',
      'dial_code' => '+1',
    ),
    22 => 
    array (
      'code' => 'BT',
      'name' => 'Bhutan',
      'dial_code' => '+975',
    ),
    23 => 
    array (
      'code' => 'BO',
      'name' => 'Bolivia',
      'dial_code' => '+591',
    ),
    24 => 
    array (
      'code' => 'BA',
      'name' => 'Bosnia and Herzegovina',
      'dial_code' => '+387',
    ),
    25 => 
    array (
      'code' => 'BW',
      'name' => 'Botswana',
      'dial_code' => '+267',
    ),
    26 => 
    array (
      'code' => 'BR',
      'name' => 'Brazil',
      'dial_code' => '+55',
    ),
    27 => 
    array (
      'code' => 'BN',
      'name' => 'Brunei Darussalam',
      'dial_code' => '+673',
    ),
    28 => 
    array (
      'code' => 'BG',
      'name' => 'Bulgaria',
      'dial_code' => '+359',
    ),
    29 => 
    array (
      'code' => 'BF',
      'name' => 'Burkina Faso',
      'dial_code' => '+226',
    ),
    30 => 
    array (
      'code' => 'BI',
      'name' => 'Burundi',
      'dial_code' => '+257',
    ),
    31 => 
    array (
      'code' => 'KH',
      'name' => 'Cambodia',
      'dial_code' => '+855',
    ),
    32 => 
    array (
      'code' => 'CM',
      'name' => 'Cameroon',
      'dial_code' => '+237',
    ),
    33 => 
    array (
      'code' => 'CA',
      'name' => 'Canada',
      'dial_code' => '+1',
    ),
    34 => 
    array (
      'code' => 'CV',
      'name' => 'Cape Verde',
      'dial_code' => '+238',
    ),
    35 => 
    array (
      'code' => 'KY',
      'name' => 'Cayman Islands',
      'dial_code' => '+1',
    ),
    36 => 
    array (
      'code' => 'CF',
      'name' => 'Central African Republic',
      'dial_code' => '+236',
    ),
    37 => 
    array (
      'code' => 'TD',
      'name' => 'Chad',
      'dial_code' => '+235',
    ),
    38 => 
    array (
      'code' => 'CL',
      'name' => 'Chile',
      'dial_code' => '+56',
    ),
    39 => 
    array (
      'code' => 'CN',
      'name' => 'China',
      'dial_code' => '+86',
    ),
    40 => 
    array (
      'code' => 'CO',
      'name' => 'Colombia',
      'dial_code' => '+57',
    ),
    41 => 
    array (
      'code' => 'KM',
      'name' => 'Comoros',
      'dial_code' => '+269',
    ),
    42 => 
    array (
      'code' => 'CG',
      'name' => 'Congo',
      'dial_code' => '+242',
    ),
    43 => 
    array (
      'code' => 'CD',
      'name' => 'Congo, The Democratic Republic of the',
      'dial_code' => '+243',
    ),
    44 => 
    array (
      'code' => 'CR',
      'name' => 'Costa Rica',
      'dial_code' => '+506',
    ),
    45 => 
    array (
      'code' => 'CI',
      'name' => 'Cote d\'Ivoire',
      'dial_code' => '+225',
    ),
    46 => 
    array (
      'code' => 'HR',
      'name' => 'Croatia',
      'dial_code' => '+385',
    ),
    47 => 
    array (
      'code' => 'CU',
      'name' => 'Cuba',
      'dial_code' => '+53',
    ),
    48 => 
    array (
      'code' => 'CY',
      'name' => 'Cyprus',
      'dial_code' => '+357',
    ),
    49 => 
    array (
      'code' => 'CZ',
      'name' => 'Czech Republic',
      'dial_code' => '+420',
    ),
    50 => 
    array (
      'code' => 'DK',
      'name' => 'Denmark',
      'dial_code' => '+45',
    ),
    51 => 
    array (
      'code' => 'DJ',
      'name' => 'Djibouti',
      'dial_code' => '+253',
    ),
    52 => 
    array (
      'code' => 'DM',
      'name' => 'Dominica',
      'dial_code' => '+1',
    ),
    53 => 
    array (
      'code' => 'DO',
      'name' => 'Dominican Republic',
      'dial_code' => '+1',
    ),
    54 => 
    array (
      'code' => 'EC',
      'name' => 'Ecuador',
      'dial_code' => '+593',
    ),
    55 => 
    array (
      'code' => 'EG',
      'name' => 'Egypt',
      'dial_code' => '+20',
    ),
    56 => 
    array (
      'code' => 'SV',
      'name' => 'El Salvador',
      'dial_code' => '+503',
    ),
    57 => 
    array (
      'code' => 'GQ',
      'name' => 'Equatorial Guinea',
      'dial_code' => '+240',
    ),
    58 => 
    array (
      'code' => 'ER',
      'name' => 'Eritrea',
      'dial_code' => '+291',
    ),
    59 => 
    array (
      'code' => 'EE',
      'name' => 'Estonia',
      'dial_code' => '+372',
    ),
    60 => 
    array (
      'code' => 'SZ',
      'name' => 'Eswatini',
      'dial_code' => '+268',
    ),
    61 => 
    array (
      'code' => 'ET',
      'name' => 'Ethiopia',
      'dial_code' => '+251',
    ),
    62 => 
    array (
      'code' => 'FJ',
      'name' => 'Fiji',
      'dial_code' => '+679',
    ),
    63 => 
    array (
      'code' => 'FI',
      'name' => 'Finland',
      'dial_code' => '+358',
    ),
    64 => 
    array (
      'code' => 'FR',
      'name' => 'France',
      'dial_code' => '+33',
    ),
    65 => 
    array (
      'code' => 'GA',
      'name' => 'Gabon',
      'dial_code' => '+241',
    ),
    66 => 
    array (
      'code' => 'GM',
      'name' => 'Gambia',
      'dial_code' => '+220',
    ),
    67 => 
    array (
      'code' => 'GE',
      'name' => 'Georgia',
      'dial_code' => '+995',
    ),
    68 => 
    array (
      'code' => 'DE',
      'name' => 'Germany',
      'dial_code' => '+49',
    ),
    69 => 
    array (
      'code' => 'GH',
      'name' => 'Ghana',
      'dial_code' => '+233',
    ),
    70 => 
    array (
      'code' => 'GR',
      'name' => 'Greece',
      'dial_code' => '+30',
    ),
    71 => 
    array (
      'code' => 'GD',
      'name' => 'Grenada',
      'dial_code' => '+1',
    ),
    72 => 
    array (
      'code' => 'GT',
      'name' => 'Guatemala',
      'dial_code' => '+502',
    ),
    73 => 
    array (
      'code' => 'GN',
      'name' => 'Guinea',
      'dial_code' => '+224',
    ),
    74 => 
    array (
      'code' => 'GW',
      'name' => 'Guinea-Bissau',
      'dial_code' => '+245',
    ),
    75 => 
    array (
      'code' => 'GY',
      'name' => 'Guyana',
      'dial_code' => '+592',
    ),
    76 => 
    array (
      'code' => 'HT',
      'name' => 'Haiti',
      'dial_code' => '+509',
    ),
    77 => 
    array (
      'code' => 'HN',
      'name' => 'Honduras',
      'dial_code' => '+504',
    ),
    78 => 
    array (
      'code' => 'HU',
      'name' => 'Hungary',
      'dial_code' => '+36',
    ),
    79 => 
    array (
      'code' => 'IS',
      'name' => 'Iceland',
      'dial_code' => '+354',
    ),
    80 => 
    array (
      'code' => 'IN',
      'name' => 'India',
      'dial_code' => '+91',
    ),
    81 => 
    array (
      'code' => 'ID',
      'name' => 'Indonesia',
      'dial_code' => '+62',
    ),
    82 => 
    array (
      'code' => 'IR',
      'name' => 'Iran',
      'dial_code' => '+98',
    ),
    83 => 
    array (
      'code' => 'IQ',
      'name' => 'Iraq',
      'dial_code' => '+964',
    ),
    84 => 
    array (
      'code' => 'IE',
      'name' => 'Ireland',
      'dial_code' => '+353',
    ),
    85 => 
    array (
      'code' => 'IL',
      'name' => 'Israel',
      'dial_code' => '+972',
    ),
    86 => 
    array (
      'code' => 'IT',
      'name' => 'Italy',
      'dial_code' => '+39',
    ),
    87 => 
    array (
      'code' => 'JM',
      'name' => 'Jamaica',
      'dial_code' => '+1',
    ),
    88 => 
    array (
      'code' => 'JP',
      'name' => 'Japan',
      'dial_code' => '+81',
    ),
    89 => 
    array (
      'code' => 'JO',
      'name' => 'Jordan',
      'dial_code' => '+962',
    ),
    90 => 
    array (
      'code' => 'KZ',
      'name' => 'Kazakhstan',
      'dial_code' => '+7',
    ),
    91 => 
    array (
      'code' => 'KE',
      'name' => 'Kenya',
      'dial_code' => '+254',
    ),
    92 => 
    array (
      'code' => 'KI',
      'name' => 'Kiribati',
      'dial_code' => '+686',
    ),
    93 => 
    array (
      'code' => 'KW',
      'name' => 'Kuwait',
      'dial_code' => '+965',
    ),
    94 => 
    array (
      'code' => 'KG',
      'name' => 'Kyrgyzstan',
      'dial_code' => '+996',
    ),
    95 => 
    array (
      'code' => 'LA',
      'name' => 'Laos',
      'dial_code' => '+856',
    ),
    96 => 
    array (
      'code' => 'LV',
      'name' => 'Latvia',
      'dial_code' => '+371',
    ),
    97 => 
    array (
      'code' => 'LB',
      'name' => 'Lebanon',
      'dial_code' => '+961',
    ),
    98 => 
    array (
      'code' => 'LS',
      'name' => 'Lesotho',
      'dial_code' => '+266',
    ),
    99 => 
    array (
      'code' => 'LR',
      'name' => 'Liberia',
      'dial_code' => '+231',
    ),
    100 => 
    array (
      'code' => 'LY',
      'name' => 'Libya',
      'dial_code' => '+218',
    ),
    101 => 
    array (
      'code' => 'LI',
      'name' => 'Liechtenstein',
      'dial_code' => '+423',
    ),
    102 => 
    array (
      'code' => 'LT',
      'name' => 'Lithuania',
      'dial_code' => '+370',
    ),
    103 => 
    array (
      'code' => 'LU',
      'name' => 'Luxembourg',
      'dial_code' => '+352',
    ),
    104 => 
    array (
      'code' => 'MO',
      'name' => 'Macau',
      'dial_code' => '+853',
    ),
    105 => 
    array (
      'code' => 'MK',
      'name' => 'Macedonia',
      'dial_code' => '+389',
    ),
    106 => 
    array (
      'code' => 'MG',
      'name' => 'Madagascar',
      'dial_code' => '+261',
    ),
    107 => 
    array (
      'code' => 'MW',
      'name' => 'Malawi',
      'dial_code' => '+265',
    ),
    108 => 
    array (
      'code' => 'MY',
      'name' => 'Malaysia',
      'dial_code' => '+60',
    ),
    109 => 
    array (
      'code' => 'MV',
      'name' => 'Maldives',
      'dial_code' => '+960',
    ),
    110 => 
    array (
      'code' => 'ML',
      'name' => 'Mali',
      'dial_code' => '+223',
    ),
    111 => 
    array (
      'code' => 'MT',
      'name' => 'Malta',
      'dial_code' => '+356',
    ),
    112 => 
    array (
      'code' => 'MH',
      'name' => 'Marshall Islands',
      'dial_code' => '+692',
    ),
    113 => 
    array (
      'code' => 'MQ',
      'name' => 'Martinique',
      'dial_code' => '+596',
    ),
    114 => 
    array (
      'code' => 'MR',
      'name' => 'Mauritania',
      'dial_code' => '+222',
    ),
    115 => 
    array (
      'code' => 'MU',
      'name' => 'Mauritius',
      'dial_code' => '+230',
    ),
    116 => 
    array (
      'code' => 'YT',
      'name' => 'Mayotte',
      'dial_code' => '+262',
    ),
    117 => 
    array (
      'code' => 'MX',
      'name' => 'Mexico',
      'dial_code' => '+52',
    ),
    118 => 
    array (
      'code' => 'FM',
      'name' => 'Micronesia',
      'dial_code' => '+691',
    ),
    119 => 
    array (
      'code' => 'MD',
      'name' => 'Moldova',
      'dial_code' => '+373',
    ),
    120 => 
    array (
      'code' => 'MC',
      'name' => 'Monaco',
      'dial_code' => '+377',
    ),
    121 => 
    array (
      'code' => 'MN',
      'name' => 'Mongolia',
      'dial_code' => '+976',
    ),
    122 => 
    array (
      'code' => 'ME',
      'name' => 'Montenegro',
      'dial_code' => '+382',
    ),
    123 => 
    array (
      'code' => 'MS',
      'name' => 'Montserrat',
      'dial_code' => '+1',
    ),
    124 => 
    array (
      'code' => 'MA',
      'name' => 'Morocco',
      'dial_code' => '+212',
    ),
    125 => 
    array (
      'code' => 'MZ',
      'name' => 'Mozambique',
      'dial_code' => '+258',
    ),
    126 => 
    array (
      'code' => 'MM',
      'name' => 'Myanmar',
      'dial_code' => '+95',
    ),
    127 => 
    array (
      'code' => 'NA',
      'name' => 'Namibia',
      'dial_code' => '+264',
    ),
    128 => 
    array (
      'code' => 'NR',
      'name' => 'Nauru',
      'dial_code' => '+674',
    ),
    129 => 
    array (
      'code' => 'NP',
      'name' => 'Nepal',
      'dial_code' => '+977',
    ),
    130 => 
    array (
      'code' => 'NL',
      'name' => 'Netherlands',
      'dial_code' => '+31',
    ),
    131 => 
    array (
      'code' => 'NC',
      'name' => 'New Caledonia',
      'dial_code' => '+687',
    ),
    132 => 
    array (
      'code' => 'NZ',
      'name' => 'New Zealand',
      'dial_code' => '+64',
    ),
    133 => 
    array (
      'code' => 'NI',
      'name' => 'Nicaragua',
      'dial_code' => '+505',
    ),
    134 => 
    array (
      'code' => 'NE',
      'name' => 'Niger',
      'dial_code' => '+227',
    ),
    135 => 
    array (
      'code' => 'NG',
      'name' => 'Nigeria',
      'dial_code' => '+234',
    ),
    136 => 
    array (
      'code' => 'NU',
      'name' => 'Niue',
      'dial_code' => '+683',
    ),
    137 => 
    array (
      'code' => 'NF',
      'name' => 'Norfolk Island',
      'dial_code' => '+672',
    ),
    138 => 
    array (
      'code' => 'MP',
      'name' => 'Northern Mariana Islands',
      'dial_code' => '+1',
    ),
    139 => 
    array (
      'code' => 'NO',
      'name' => 'Norway',
      'dial_code' => '+47',
    ),
    140 => 
    array (
      'code' => 'OM',
      'name' => 'Oman',
      'dial_code' => '+968',
    ),
    141 => 
    array (
      'code' => 'PK',
      'name' => 'Pakistan',
      'dial_code' => '+92',
    ),
    142 => 
    array (
      'code' => 'PW',
      'name' => 'Palau',
      'dial_code' => '+680',
    ),
    143 => 
    array (
      'code' => 'PA',
      'name' => 'Panama',
      'dial_code' => '+507',
    ),
    144 => 
    array (
      'code' => 'PG',
      'name' => 'Papua New Guinea',
      'dial_code' => '+675',
    ),
    145 => 
    array (
      'code' => 'PY',
      'name' => 'Paraguay',
      'dial_code' => '+595',
    ),
    146 => 
    array (
      'code' => 'PE',
      'name' => 'Peru',
      'dial_code' => '+51',
    ),
    147 => 
    array (
      'code' => 'PH',
      'name' => 'Philippines',
      'dial_code' => '+63',
    ),
    148 => 
    array (
      'code' => 'PL',
      'name' => 'Poland',
      'dial_code' => '+48',
    ),
    149 => 
    array (
      'code' => 'PT',
      'name' => 'Portugal',
      'dial_code' => '+351',
    ),
    150 => 
    array (
      'code' => 'PR',
      'name' => 'Puerto Rico',
      'dial_code' => '+1',
    ),
    151 => 
    array (
      'code' => 'QA',
      'name' => 'Qatar',
      'dial_code' => '+974',
    ),
    152 => 
    array (
      'code' => 'RO',
      'name' => 'Romania',
      'dial_code' => '+40',
    ),
    153 => 
    array (
      'code' => 'RU',
      'name' => 'Russia',
      'dial_code' => '+7',
    ),
    154 => 
    array (
      'code' => 'RW',
      'name' => 'Rwanda',
      'dial_code' => '+250',
    ),
    155 => 
    array (
      'code' => 'RE',
      'name' => 'Reunion',
      'dial_code' => '+262',
    ),
    156 => 
    array (
      'code' => 'BL',
      'name' => 'Saint Barthelemy',
      'dial_code' => '+590',
    ),
    157 => 
    array (
      'code' => 'SH',
      'name' => 'Saint Helena',
      'dial_code' => '+290',
    ),
    158 => 
    array (
      'code' => 'KN',
      'name' => 'Saint Kitts and Nevis',
      'dial_code' => '+1',
    ),
    159 => 
    array (
      'code' => 'LC',
      'name' => 'Saint Lucia',
      'dial_code' => '+1',
    ),
    160 => 
    array (
      'code' => 'MF',
      'name' => 'Saint Martin',
      'dial_code' => '+590',
    ),
    161 => 
    array (
      'code' => 'SX',
      'name' => 'Saint Martin',
      'dial_code' => '+1',
    ),
    162 => 
    array (
      'code' => 'PM',
      'name' => 'Saint Pierre and Miquelon',
      'dial_code' => '+508',
    ),
    163 => 
    array (
      'code' => 'VC',
      'name' => 'Saint Vincent and the Grenadines',
      'dial_code' => '+1',
    ),
    164 => 
    array (
      'code' => 'WS',
      'name' => 'Samoa',
      'dial_code' => '+685',
    ),
    165 => 
    array (
      'code' => 'SM',
      'name' => 'San Marino',
      'dial_code' => '+378',
    ),
    166 => 
    array (
      'code' => 'ST',
      'name' => 'Sao Tome and Principe',
      'dial_code' => '+239',
    ),
    167 => 
    array (
      'code' => 'SA',
      'name' => 'Saudi Arabia',
      'dial_code' => '+966',
    ),
    168 => 
    array (
      'code' => 'SN',
      'name' => 'Senegal',
      'dial_code' => '+221',
    ),
    169 => 
    array (
      'code' => 'RS',
      'name' => 'Serbia',
      'dial_code' => '+381',
    ),
    170 => 
    array (
      'code' => 'SC',
      'name' => 'Seychelles',
      'dial_code' => '+248',
    ),
    171 => 
    array (
      'code' => 'SL',
      'name' => 'Sierra Leone',
      'dial_code' => '+232',
    ),
    172 => 
    array (
      'code' => 'SG',
      'name' => 'Singapore',
      'dial_code' => '+65',
    ),
    173 => 
    array (
      'code' => 'SK',
      'name' => 'Slovakia',
      'dial_code' => '+421',
    ),
    174 => 
    array (
      'code' => 'SI',
      'name' => 'Slovenia',
      'dial_code' => '+386',
    ),
    175 => 
    array (
      'code' => 'SB',
      'name' => 'Solomon Islands',
      'dial_code' => '+677',
    ),
    176 => 
    array (
      'code' => 'SO',
      'name' => 'Somalia',
      'dial_code' => '+252',
    ),
    177 => 
    array (
      'code' => 'ZA',
      'name' => 'South Africa',
      'dial_code' => '+27',
    ),
    178 => 
    array (
      'code' => 'GS',
      'name' => 'South Georgia and the South Sandwich Islands',
      'dial_code' => '+500',
    ),
    179 => 
    array (
      'code' => 'KR',
      'name' => 'South Korea',
      'dial_code' => '+82',
    ),
    180 => 
    array (
      'code' => 'ES',
      'name' => 'Spain',
      'dial_code' => '+34',
    ),
    181 => 
    array (
      'code' => 'LK',
      'name' => 'Sri Lanka',
      'dial_code' => '+94',
    ),
    182 => 
    array (
      'code' => 'SD',
      'name' => 'Sudan',
      'dial_code' => '+249',
    ),
    183 => 
    array (
      'code' => 'SR',
      'name' => 'Suriname',
      'dial_code' => '+597',
    ),
    184 => 
    array (
      'code' => 'SJ',
      'name' => 'Svalbard and Jan Mayen',
      'dial_code' => '+47',
    ),
    185 => 
    array (
      'code' => 'SE',
      'name' => 'Sweden',
      'dial_code' => '+46',
    ),
    186 => 
    array (
      'code' => 'CH',
      'name' => 'Switzerland',
      'dial_code' => '+41',
    ),
    187 => 
    array (
      'code' => 'SY',
      'name' => 'Syria',
      'dial_code' => '+963',
    ),
    188 => 
    array (
      'code' => 'TW',
      'name' => 'Taiwan',
      'dial_code' => '+886',
    ),
    189 => 
    array (
      'code' => 'TJ',
      'name' => 'Tajikistan',
      'dial_code' => '+992',
    ),
    190 => 
    array (
      'code' => 'TZ',
      'name' => 'Tanzania',
      'dial_code' => '+255',
    ),
    191 => 
    array (
      'code' => 'TH',
      'name' => 'Thailand',
      'dial_code' => '+66',
    ),
    192 => 
    array (
      'code' => 'TL',
      'name' => 'Timor-Leste',
      'dial_code' => '+670',
    ),
    193 => 
    array (
      'code' => 'TG',
      'name' => 'Togo',
      'dial_code' => '+228',
    ),
    194 => 
    array (
      'code' => 'TK',
      'name' => 'Tokelau',
      'dial_code' => '+690',
    ),
    195 => 
    array (
      'code' => 'TO',
      'name' => 'Tonga',
      'dial_code' => '+676',
    ),
    196 => 
    array (
      'code' => 'TT',
      'name' => 'Trinidad and Tobago',
      'dial_code' => '+1',
    ),
    197 => 
    array (
      'code' => 'TN',
      'name' => 'Tunisia',
      'dial_code' => '+216',
    ),
    198 => 
    array (
      'code' => 'TR',
      'name' => 'Turkey',
      'dial_code' => '+90',
    ),
    199 => 
    array (
      'code' => 'TM',
      'name' => 'Turkmenistan',
      'dial_code' => '+993',
    ),
    200 => 
    array (
      'code' => 'TC',
      'name' => 'Turks and Caicos Islands',
      'dial_code' => '+1',
    ),
    201 => 
    array (
      'code' => 'TV',
      'name' => 'Tuvalu',
      'dial_code' => '+688',
    ),
    202 => 
    array (
      'code' => 'UG',
      'name' => 'Uganda',
      'dial_code' => '+256',
    ),
    203 => 
    array (
      'code' => 'UA',
      'name' => 'Ukraine',
      'dial_code' => '+380',
    ),
    204 => 
    array (
      'code' => 'AE',
      'name' => 'United Arab Emirates',
      'dial_code' => '+971',
    ),
    205 => 
    array (
      'code' => 'GB',
      'name' => 'United Kingdom',
      'dial_code' => '+44',
    ),
    206 => 
    array (
      'code' => 'US',
      'name' => 'United States of America',
      'dial_code' => '+1',
    ),
    207 => 
    array (
      'code' => 'UY',
      'name' => 'Uruguay',
      'dial_code' => '+598',
    ),
    208 => 
    array (
      'code' => 'UZ',
      'name' => 'Uzbekistan',
      'dial_code' => '+998',
    ),
    209 => 
    array (
      'code' => 'VU',
      'name' => 'Vanuatu',
      'dial_code' => '+678',
    ),
    210 => 
    array (
      'code' => 'VA',
      'name' => 'Vatican City',
      'dial_code' => '+39',
    ),
    211 => 
    array (
      'code' => 'VE',
      'name' => 'Venezuela',
      'dial_code' => '+58',
    ),
    212 => 
    array (
      'code' => 'VN',
      'name' => 'Vietnam',
      'dial_code' => '+84',
    ),
    213 => 
    array (
      'code' => 'WF',
      'name' => 'Wallis and Futuna',
      'dial_code' => '+681',
    ),
    214 => 
    array (
      'code' => 'EH',
      'name' => 'Western Sahara',
      'dial_code' => '+212',
    ),
    215 => 
    array (
      'code' => 'YE',
      'name' => 'Yemen',
      'dial_code' => '+967',
    ),
    216 => 
    array (
      'code' => 'ZM',
      'name' => 'Zambia',
      'dial_code' => '+260',
    ),
    217 => 
    array (
      'code' => 'ZW',
      'name' => 'Zimbabwe',
      'dial_code' => '+263',
    ),
  ),
  'database' => 
  array (
    'default' => 'mysql',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'url' => NULL,
        'database' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/database/database.sqlite',
        'prefix' => '',
        'foreign_key_constraints' => true,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'forge',
        'username' => 'forge',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => true,
        'engine' => NULL,
        'options' => 
        array (
        ),
        'persistent' => true,
      ),
      'mongodb' => 
      array (
        'driver' => 'mongodb',
        'dsn' => NULL,
        'database' => 'test',
        'options' => 
        array (
          'retryWrites' => true,
          'w' => 'majority',
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'url' => NULL,
        'host' => '127.0.0.1',
        'port' => '5432',
        'database' => 'forge',
        'username' => 'forge',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'search_path' => 'public',
        'sslmode' => 'prefer',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'url' => NULL,
        'host' => 'localhost',
        'port' => '1433',
        'database' => 'forge',
        'username' => 'forge',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'client' => 'phpredis',
      'options' => 
      array (
        'cluster' => 'redis',
        'prefix' => 'laravel_database_',
      ),
      'default' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '0',
      ),
      'cache' => 
      array (
        'url' => NULL,
        'host' => '127.0.0.1',
        'username' => NULL,
        'password' => NULL,
        'port' => '6379',
        'database' => '1',
      ),
    ),
  ),
  'debugbar' => 
  array (
    'enabled' => NULL,
    'hide_empty_tabs' => true,
    'except' => 
    array (
      0 => 'telescope*',
      1 => 'horizon*',
    ),
    'storage' => 
    array (
      'enabled' => true,
      'open' => NULL,
      'driver' => 'file',
      'path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/debugbar',
      'connection' => NULL,
      'provider' => '',
      'hostname' => '127.0.0.1',
      'port' => 2304,
    ),
    'editor' => 'phpstorm',
    'remote_sites_path' => NULL,
    'local_sites_path' => NULL,
    'include_vendors' => true,
    'capture_ajax' => true,
    'add_ajax_timing' => false,
    'ajax_handler_auto_show' => true,
    'ajax_handler_enable_tab' => true,
    'defer_datasets' => false,
    'error_handler' => false,
    'clockwork' => false,
    'collectors' => 
    array (
      'phpinfo' => false,
      'messages' => true,
      'time' => true,
      'memory' => true,
      'exceptions' => true,
      'log' => true,
      'db' => true,
      'views' => true,
      'route' => false,
      'auth' => false,
      'gate' => true,
      'session' => false,
      'symfony_request' => true,
      'mail' => true,
      'laravel' => true,
      'events' => false,
      'default_request' => false,
      'logs' => false,
      'files' => false,
      'config' => false,
      'cache' => false,
      'models' => true,
      'livewire' => true,
      'jobs' => false,
      'pennant' => false,
    ),
    'options' => 
    array (
      'time' => 
      array (
        'memory_usage' => false,
      ),
      'messages' => 
      array (
        'trace' => true,
        'capture_dumps' => false,
      ),
      'memory' => 
      array (
        'reset_peak' => false,
        'with_baseline' => false,
        'precision' => 0,
      ),
      'auth' => 
      array (
        'show_name' => true,
        'show_guards' => true,
      ),
      'db' => 
      array (
        'with_params' => true,
        'exclude_paths' => 
        array (
        ),
        'backtrace' => true,
        'backtrace_exclude_paths' => 
        array (
        ),
        'timeline' => false,
        'duration_background' => true,
        'explain' => 
        array (
          'enabled' => false,
        ),
        'hints' => false,
        'show_copy' => true,
        'slow_threshold' => false,
        'memory_usage' => false,
        'soft_limit' => 100,
        'hard_limit' => 500,
      ),
      'mail' => 
      array (
        'timeline' => true,
        'show_body' => true,
      ),
      'views' => 
      array (
        'timeline' => true,
        'data' => false,
        'group' => 50,
        'exclude_paths' => 
        array (
          0 => 'vendor/filament',
        ),
      ),
      'route' => 
      array (
        'label' => true,
      ),
      'session' => 
      array (
        'hiddens' => 
        array (
        ),
      ),
      'symfony_request' => 
      array (
        'label' => true,
        'hiddens' => 
        array (
        ),
      ),
      'events' => 
      array (
        'data' => false,
      ),
      'logs' => 
      array (
        'file' => NULL,
      ),
      'cache' => 
      array (
        'values' => true,
      ),
    ),
    'inject' => true,
    'route_prefix' => '_debugbar',
    'route_middleware' => 
    array (
    ),
    'route_domain' => NULL,
    'theme' => 'auto',
    'debug_backtrace_limit' => 50,
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/app',
        'throw' => false,
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/app/public',
        'url' => '/storage',
        'visibility' => 'public',
        'throw' => false,
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => NULL,
        'secret' => NULL,
        'region' => NULL,
        'bucket' => NULL,
        'url' => NULL,
        'endpoint' => NULL,
        'use_path_style_endpoint' => false,
        'throw' => false,
      ),
    ),
    'links' => 
    array (
      '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/public/storage' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/app/public',
    ),
  ),
  'global' => 
  array (
    'date_format' => 'Y-m-d',
    'time_format' => 'H:i:s',
    'primary_language' => 'en',
    'available_languages' => 
    array (
      'en' => 'English',
      'ar' => 'Arabic',
      'fr' => 'French',
    ),
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 10,
    ),
    'argon' => 
    array (
      'memory' => 65536,
      'threads' => 1,
      'time' => 4,
    ),
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'deprecations' => 
    array (
      'channel' => 'null',
      'trace' => false,
    ),
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'single',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/logs/laravel.log',
        'level' => 'debug',
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'critical',
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
          'connectionString' => 'tls://:',
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'formatter' => NULL,
        'with' => 
        array (
          'stream' => 'php://stderr',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'debug',
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
      ),
      'null' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\NullHandler',
      ),
      'emergency' => 
      array (
        'path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/logs/laravel.log',
      ),
    ),
  ),
  'mail' => 
  array (
    'default' => 'smtp',
    'mailers' => 
    array (
      'smtp' => 
      array (
        'transport' => 'smtp',
        'host' => 'smtp.mailgun.org',
        'port' => 587,
        'encryption' => 'tls',
        'username' => NULL,
        'password' => NULL,
        'timeout' => NULL,
        'local_domain' => NULL,
      ),
      'ses' => 
      array (
        'transport' => 'ses',
      ),
      'mailgun' => 
      array (
        'transport' => 'mailgun',
      ),
      'postmark' => 
      array (
        'transport' => 'postmark',
      ),
      'sendmail' => 
      array (
        'transport' => 'sendmail',
        'path' => '/usr/sbin/sendmail -bs -i',
      ),
      'log' => 
      array (
        'transport' => 'log',
        'channel' => NULL,
      ),
      'array' => 
      array (
        'transport' => 'array',
      ),
      'failover' => 
      array (
        'transport' => 'failover',
        'mailers' => 
        array (
          0 => 'smtp',
          1 => 'log',
        ),
      ),
    ),
    'from' => 
    array (
      'address' => 'hello@example.com',
      'name' => 'Example',
    ),
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/resources/views/vendor/mail',
      ),
    ),
  ),
  'panel' => 
  array (
    'date_format' => 'Y-m-d',
    'time_format' => 'H:i:s',
    'primary_language' => 'en',
    'available_languages' => 
    array (
      'en' => 'English',
      'ar' => 'Arabic',
      'fr' => 'French',
    ),
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
        'after_commit' => false,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => 0,
        'after_commit' => false,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => NULL,
        'secret' => NULL,
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'default',
        'suffix' => NULL,
        'region' => 'us-east-1',
        'after_commit' => false,
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
        'after_commit' => false,
      ),
    ),
    'failed' => 
    array (
      'driver' => 'database-uuids',
      'database' => 'mysql',
      'table' => 'failed_jobs',
    ),
  ),
  'sanctum' => 
  array (
    'stateful' => 
    array (
      0 => 'localhost',
      1 => 'localhost:3000',
      2 => '127.0.0.1',
      3 => '127.0.0.1:8000',
      4 => '::1',
      5 => 'localhost',
    ),
    'guard' => 
    array (
      0 => 'web',
    ),
    'expiration' => NULL,
    'token_prefix' => '',
    'middleware' => 
    array (
      'verify_csrf_token' => 'App\\Http\\Middleware\\VerifyCsrfToken',
      'encrypt_cookies' => 'App\\Http\\Middleware\\EncryptCookies',
    ),
  ),
  'services' => 
  array (
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
      'endpoint' => 'api.mailgun.net',
      'scheme' => 'https',
    ),
    'postmark' => 
    array (
      'token' => NULL,
    ),
    'ses' => 
    array (
      'key' => NULL,
      'secret' => NULL,
      'region' => 'us-east-1',
    ),
  ),
  'session' => 
  array (
    'driver' => 'file',
    'lifetime' => 120,
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'laravel_session',
    'path' => '/',
    'domain' => NULL,
    'secure' => NULL,
    'http_only' => true,
    'same_site' => 'lax',
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/resources/views',
    ),
    'compiled' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/storage/framework/views',
  ),
  'image' => 
  array (
    'driver' => 'gd',
  ),
  'migrations-generator' => 
  array (
    'migration_template_path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/vendor/kitloong/laravel-migrations-generator/config/../stubs/migration.generate.stub',
    'migration_target_path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new/database/migrations',
    'filename_pattern' => 
    array (
      'table' => '[datetime]_create_[name]_table.php',
      'view' => '[datetime]_create_[name]_view.php',
      'procedure' => '[datetime]_create_[name]_proc.php',
      'foreign_key' => '[datetime]_add_foreign_keys_to_[name]_table.php',
    ),
  ),
  'flare' => 
  array (
    'key' => NULL,
    'flare_middleware' => 
    array (
      0 => 'Spatie\\FlareClient\\FlareMiddleware\\RemoveRequestIp',
      1 => 'Spatie\\FlareClient\\FlareMiddleware\\AddGitInformation',
      2 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddNotifierName',
      3 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddEnvironmentInformation',
      4 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionInformation',
      5 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddDumps',
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddLogs' => 
      array (
        'maximum_number_of_collected_logs' => 200,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddQueries' => 
      array (
        'maximum_number_of_collected_queries' => 200,
        'report_query_bindings' => true,
      ),
      'Spatie\\LaravelIgnition\\FlareMiddleware\\AddJobs' => 
      array (
        'max_chained_job_reporting_depth' => 5,
      ),
      6 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddContext',
      7 => 'Spatie\\LaravelIgnition\\FlareMiddleware\\AddExceptionHandledStatus',
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestBodyFields' => 
      array (
        'censor_fields' => 
        array (
          0 => 'password',
          1 => 'password_confirmation',
        ),
      ),
      'Spatie\\FlareClient\\FlareMiddleware\\CensorRequestHeaders' => 
      array (
        'headers' => 
        array (
          0 => 'API-KEY',
          1 => 'Authorization',
          2 => 'Cookie',
          3 => 'Set-Cookie',
          4 => 'X-CSRF-TOKEN',
          5 => 'X-XSRF-TOKEN',
        ),
      ),
    ),
    'send_logs_as_events' => true,
  ),
  'ignition' => 
  array (
    'editor' => 'phpstorm',
    'theme' => 'auto',
    'enable_share_button' => true,
    'register_commands' => false,
    'solution_providers' => 
    array (
      0 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\BadMethodCallSolutionProvider',
      1 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\MergeConflictSolutionProvider',
      2 => 'Spatie\\Ignition\\Solutions\\SolutionProviders\\UndefinedPropertySolutionProvider',
      3 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\IncorrectValetDbCredentialsSolutionProvider',
      4 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingAppKeySolutionProvider',
      5 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\DefaultDbNameSolutionProvider',
      6 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\TableNotFoundSolutionProvider',
      7 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingImportSolutionProvider',
      8 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\InvalidRouteActionSolutionProvider',
      9 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\ViewNotFoundSolutionProvider',
      10 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\RunningLaravelDuskInProductionProvider',
      11 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingColumnSolutionProvider',
      12 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownValidationSolutionProvider',
      13 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingMixManifestSolutionProvider',
      14 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingViteManifestSolutionProvider',
      15 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\MissingLivewireComponentSolutionProvider',
      16 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UndefinedViewVariableSolutionProvider',
      17 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\GenericLaravelExceptionSolutionProvider',
      18 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\OpenAiSolutionProvider',
      19 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\SailNetworkSolutionProvider',
      20 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMysql8CollationSolutionProvider',
      21 => 'Spatie\\LaravelIgnition\\Solutions\\SolutionProviders\\UnknownMariadbCollationSolutionProvider',
    ),
    'ignored_solution_providers' => 
    array (
    ),
    'enable_runnable_solutions' => NULL,
    'remote_sites_path' => '/Users/macbookair/Desktop/uber/codecanyon-59633641-rideon-taxi-complete-taxi-booking-solution/Source_code_1.1/Code/Admin/new',
    'local_sites_path' => '',
    'housekeeping_endpoint_prefix' => '_ignition',
    'settings_file_path' => '',
    'recorders' => 
    array (
      0 => 'Spatie\\LaravelIgnition\\Recorders\\DumpRecorder\\DumpRecorder',
      1 => 'Spatie\\LaravelIgnition\\Recorders\\JobRecorder\\JobRecorder',
      2 => 'Spatie\\LaravelIgnition\\Recorders\\LogRecorder\\LogRecorder',
      3 => 'Spatie\\LaravelIgnition\\Recorders\\QueryRecorder\\QueryRecorder',
    ),
    'open_ai_key' => NULL,
    'with_stack_frame_arguments' => true,
    'argument_reducers' => 
    array (
      0 => 'Spatie\\Backtrace\\Arguments\\Reducers\\BaseTypeArgumentReducer',
      1 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ArrayArgumentReducer',
      2 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StdClassArgumentReducer',
      3 => 'Spatie\\Backtrace\\Arguments\\Reducers\\EnumArgumentReducer',
      4 => 'Spatie\\Backtrace\\Arguments\\Reducers\\ClosureArgumentReducer',
      5 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeArgumentReducer',
      6 => 'Spatie\\Backtrace\\Arguments\\Reducers\\DateTimeZoneArgumentReducer',
      7 => 'Spatie\\Backtrace\\Arguments\\Reducers\\SymphonyRequestArgumentReducer',
      8 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\ModelArgumentReducer',
      9 => 'Spatie\\LaravelIgnition\\ArgumentReducers\\CollectionArgumentReducer',
      10 => 'Spatie\\Backtrace\\Arguments\\Reducers\\StringableArgumentReducer',
    ),
  ),
  'media-library' => 
  array (
    'disk_name' => 'public',
    'max_file_size' => 10485760,
    'queue_connection_name' => 'sync',
    'queue_name' => '',
    'queue_conversions_by_default' => true,
    'media_model' => 'Spatie\\MediaLibrary\\MediaCollections\\Models\\Media',
    'use_default_collection_serialization' => false,
    'temporary_upload_model' => 'Spatie\\MediaLibraryPro\\Models\\TemporaryUpload',
    'enable_temporary_uploads_session_affinity' => true,
    'generate_thumbnails_for_temporary_uploads' => true,
    'file_namer' => 'Spatie\\MediaLibrary\\Support\\FileNamer\\DefaultFileNamer',
    'path_generator' => 'Spatie\\MediaLibrary\\Support\\PathGenerator\\DefaultPathGenerator',
    'file_remover_class' => 'Spatie\\MediaLibrary\\Support\\FileRemover\\DefaultFileRemover',
    'custom_path_generators' => 
    array (
    ),
    'url_generator' => 'Spatie\\MediaLibrary\\Support\\UrlGenerator\\DefaultUrlGenerator',
    'moves_media_on_update' => false,
    'version_urls' => false,
    'image_optimizers' => 
    array (
      'Spatie\\ImageOptimizer\\Optimizers\\Jpegoptim' => 
      array (
        0 => '-m85',
        1 => '--force',
        2 => '--strip-all',
        3 => '--all-progressive',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Pngquant' => 
      array (
        0 => '--force',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Optipng' => 
      array (
        0 => '-i0',
        1 => '-o2',
        2 => '-quiet',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Svgo' => 
      array (
        0 => '--disable=cleanupIDs',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Gifsicle' => 
      array (
        0 => '-b',
        1 => '-O3',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Cwebp' => 
      array (
        0 => '-m 6',
        1 => '-pass 10',
        2 => '-mt',
        3 => '-q 90',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Avifenc' => 
      array (
        0 => '-a cq-level=23',
        1 => '-j all',
        2 => '--min 0',
        3 => '--max 63',
        4 => '--minalpha 0',
        5 => '--maxalpha 63',
        6 => '-a end-usage=q',
        7 => '-a tune=ssim',
      ),
    ),
    'image_generators' => 
    array (
      0 => 'Spatie\\MediaLibrary\\Conversions\\ImageGenerators\\Image',
      1 => 'Spatie\\MediaLibrary\\Conversions\\ImageGenerators\\Webp',
      2 => 'Spatie\\MediaLibrary\\Conversions\\ImageGenerators\\Avif',
      3 => 'Spatie\\MediaLibrary\\Conversions\\ImageGenerators\\Pdf',
      4 => 'Spatie\\MediaLibrary\\Conversions\\ImageGenerators\\Svg',
      5 => 'Spatie\\MediaLibrary\\Conversions\\ImageGenerators\\Video',
    ),
    'temporary_directory_path' => NULL,
    'image_driver' => 'gd',
    'ffmpeg_path' => '/usr/bin/ffmpeg',
    'ffprobe_path' => '/usr/bin/ffprobe',
    'jobs' => 
    array (
      'perform_conversions' => 'Spatie\\MediaLibrary\\Conversions\\Jobs\\PerformConversionsJob',
      'generate_responsive_images' => 'Spatie\\MediaLibrary\\ResponsiveImages\\Jobs\\GenerateResponsiveImagesJob',
    ),
    'media_downloader' => 'Spatie\\MediaLibrary\\Downloaders\\DefaultDownloader',
    'remote' => 
    array (
      'extra_headers' => 
      array (
        'CacheControl' => 'max-age=604800',
      ),
    ),
    'responsive_images' => 
    array (
      'width_calculator' => 'Spatie\\MediaLibrary\\ResponsiveImages\\WidthCalculator\\FileSizeOptimizedWidthCalculator',
      'use_tiny_placeholders' => true,
      'tiny_placeholder_generator' => 'Spatie\\MediaLibrary\\ResponsiveImages\\TinyPlaceholderGenerator\\Blurred',
    ),
    'enable_vapor_uploads' => false,
    'default_loading_attribute_value' => NULL,
    'prefix' => '',
  ),
  'datatables' => 
  array (
    'search' => 
    array (
      'smart' => true,
      'multi_term' => true,
      'case_insensitive' => true,
      'use_wildcards' => false,
      'starts_with' => false,
    ),
    'index_column' => 'DT_RowIndex',
    'engines' => 
    array (
      'eloquent' => 'Yajra\\DataTables\\EloquentDataTable',
      'query' => 'Yajra\\DataTables\\QueryDataTable',
      'collection' => 'Yajra\\DataTables\\CollectionDataTable',
      'resource' => 'Yajra\\DataTables\\ApiResourceDataTable',
    ),
    'builders' => 
    array (
    ),
    'nulls_last_sql' => ':column :direction NULLS LAST',
    'error' => NULL,
    'columns' => 
    array (
      'excess' => 
      array (
        0 => 'rn',
        1 => 'row_num',
      ),
      'escape' => '*',
      'raw' => 
      array (
        0 => 'action',
      ),
      'blacklist' => 
      array (
        0 => 'password',
        1 => 'remember_token',
      ),
      'whitelist' => '*',
    ),
    'json' => 
    array (
      'header' => 
      array (
      ),
      'options' => 0,
    ),
    'callback' => 
    array (
      0 => '$',
      1 => '$.',
      2 => 'function',
    ),
  ),
  'general' => 
  array (
    'general_name' => 'Rideon',
    'general_email' => 'info11@sizhitsolutions.com',
    'general_phone' => '9540223464',
    'general_default_currency' => 'USD',
    'general_default_language' => 'en',
    'general_logo' => 'logo/608330.714930.png',
    'general_favicon' => 'logo/744152.appIcons.png',
    'personalization_money_format' => 'after',
    'messagewizard_phone_no' => '9625847856',
    'messagewizard_twilio_sid' => 'ytuyti',
    'messagewizard_twilio_token' => 'yturtu',
    'messagewizard_defaults' => 'ytutyu',
    'messagewizard_status' => '1',
    'emailwizard_driver' => 'smtp',
    'emailwizard_emai_host' => 'admin@gmail.com',
    'emailwizard_port' => '507',
    'emailwizard_from_address' => 'testuser@gmail.com',
    'emailwizard_encryption' => 'tls',
    'emailwizard_username' => 'rwer',
    'emailwizard_password' => 'ewrwer',
    'api_google_client_id' => 'ewtret',
    'api_google_client_secret' => 'wetretret',
    'api_google_map_key' => 'test',
    'socialmedia_facebook' => '',
    'socialmedia_google_plus' => '#',
    'socialnetwork_facebook_login' => '1',
    'socialnetwork_google_login' => '1',
    'paypal_status' => 'Active',
    'paypal_username' => 'agds',
    'paypal_password' => 'desd',
    'paypal_signature' => 'etret',
    'paypal_mode' => 'were',
    'stripe_status' => 'Active',
    'stripe_secret_key' => 'rtyrtfgg',
    'stripe_publishable_key' => 'sddkjl',
    'messagewizard_key' => 'test',
    'messagewizard_secret' => 'test',
    'emailwizard_key' => 'postmaster@sandbox70f6bbf8761741ee89c40d0bd18dcb4a.mailgun.org',
    'emailwizard_secret' => 'd7c365ca9fca566718058fc5631ce26f-451410ff-4556eb25',
    'options' => 'test',
    'general_description' => 'Rideon',
    'general_loginBackgroud' => 'logo/826379.screen3.jpg',
    'msg91_key' => 'msg91key 132422',
    'msg91_secret' => 'msg91key hidden1',
    'twillio_key' => 'test',
    'twillio_secret' => 'test',
    'nexmo_key' => 'nexmo key5',
    'test_paypal_client_id' => 'test',
    'test_paypal_secret_key' => 'test',
    'live_paypal_client_id' => 'test',
    'live_paypal_secret_key' => 'test',
    'paypal_options' => 'test',
    'stripe_options' => 'test',
    'test_stripe_public_key' => 'test',
    'test_stripe_secret_key' => 'test',
    'live_stripe_public_key' => 'test',
    'live_stripe_secret_key' => 'test',
    'razorpay_options' => 'test',
    'test_razorpay_key_id' => 'test',
    'test_razorpay_secret_key' => 'test',
    'live_razorpay_key_id' => 'test',
    'live_razorpay_secret_key' => 'test',
    'general_captcha' => 'no',
    'site_key' => 'test',
    'private_key' => 'test',
    'socialnetwork_apple_login' => '1',
    'twillio_number' => 'test',
    'pushnotification_key' => 'AAAArMZjlK0:APA91bHBFYGyQbU40zONnMHgznc4TEnu324hkfDlorWRsoy1nL84kpTAtMis2NiL5bOyzwW22xL-UrvmfkvpAFGXNhZWBBgpwW4QrK_ep0VIgimiLhAwLVHk2J522lEyW-o673G2i775',
    'nonage_status' => 'Active',
    'twillio_status' => 'Inactive',
    'host' => 'test',
    'port' => '111',
    'username' => 'test',
    'password' => 'test',
    'encryption' => 'test',
    'from_email' => 'test',
    'onesignal_app_id' => 'test',
    'onesignal_rest_api_key' => 'test',
    'push_notification_status' => 'onesignal',
    'sinch_service_plan_id' => 'test',
    'sinch_api_token' => 'test',
    'sinch_sender_number' => 'test',
    'sinch_status' => 'Inactive',
    'sms_provider_name' => 'nonage',
    'messagewizard_sender_number' => 'test',
    'onlinepayment' => 'Inactive',
    'msg91_auth_key' => 'test',
    'msg91_template_id' => 'test',
    'currency_auth_key' => 'test',
    'auto_fill_otp' => '1',
    'total_number_of_bookings_per_day' => '20',
    'multicurrency_status' => '0',
    'razorpay_status' => 'Inactive',
    'general_default_phone_country' => '+91',
    'general_default_country_code' => 'IN',
    'onesignal_app_id_driver' => 'b27d2973-b38a-45d7-b4ef-89e069525e57',
    'onesignal_rest_api_key_driver' => 'os_v2_app_nnqev6oaozdy7gqo6m6bf7rznl6rk3qcs73eblvko4bil7fdf5graw3hcl34zjzgbgp2f2uovs4yxdzvu4y5atvotqisnmxk5appjmy',
    'firebase_update_interval' => '5',
    'location_accuracy_threshold' => '10',
    'background_location_interval' => '10',
    'driver_search_interval' => '60',
    'use_google_after_pickup' => '0',
    'use_google_before_pickup' => '0',
    'minimum_hits_time' => '10',
    'use_google_source_destination' => '0',
    'cash_status' => 'Active',
    'personalization_row_per_page' => '25',
    'personalization_date_separator' => '-',
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
);
