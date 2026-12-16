<?php
declare(strict_types=1);

// Local XAMPP defaults. Replace these values before deploying anywhere public.
const APP_NAME = 'PAWPAW';
const APP_BASE_URL = '/PAWPAW/PAWPAW/public';
const APP_DEBUG = true;

const DB_HOST = '127.0.0.1';
const DB_NAME = 'pawpaw';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

const MAIL_FROM = 'noreply@pawpaw.local';
const CONTACT_EMAIL = 'iletisim@pawpaw.local';
const MAIL_LOG = __DIR__ . '/../../storage/mail.log';

date_default_timezone_set('Europe/Istanbul');
