<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail = 'vionatasylle@gmail.com'; 
    public string $fromName = 'Bagian Administrasi Evaluasi Program BPDAS Musi'; // Nama pengirim telah diubah
    public string $recipients = '';

    /**
     * The "user agent"
     */
    public string $userAgent = 'CodeIgniter';

    /**
     * The mail sending protocol: mail, sendmail, smtp
     */
    public string $protocol = 'smtp';

    /**
     * The server path to Sendmail.
     */
    public string $mailPath = '/usr/sbin/sendmail';

    /**
     * SMTP Server Hostname
     */
    // REKOMENDASI PERUBAHAN: Gunakan 'smtp.gmail.com' saja, tanpa 'ssl://'
    public string $SMTPHost = 'smtp.gmail.com'; // SEBELUMNYA: 'ssl://smtp.googlemail.com'
    public string $SMTPUser = 'vionatasylle@gmail.com'; // Pastikan ini email Anda yang benar
    public string $SMTPPass = 'hlfygwgyahfklfyy'; // ***PENTING: Gunakan App Password untuk Gmail jika 2FA aktif***
    public int    $SMTPPort = 465; // Port umum untuk SSL/TLS
    public string $SMTPCrypto = 'ssl'; // Atau 'tls' jika port 587 (disarankan 'tls' dengan port 587)

    /**
     * SMTP Timeout (in seconds)
     */
    public int $SMTPTimeout = 5;

    /**
     * Enable persistent SMTP connections
     */
    public bool $SMTPKeepAlive = false;

    /**
     * Enable word-wrap
     */
    public bool $wordWrap = true;

    /**
     * Character count to wrap at
     */
    public int $wrapChars = 76;

    /**
     * Type of mail, either 'text' or 'html'
     */
    // REKOMENDASI PERUBAHAN: Jika Anda mengirim HTML email, ubah ke 'html'
    public string $mailType = 'text'; 

    /**
     * Character set (utf-8, iso-8859-1, etc.)
     */
    public string $charset = 'UTF-8';

    /**
     * Whether to validate the email address
     */
    // REKOMENDASI PERUBAHAN: Untuk validasi email yang lebih baik, atur ke true
    public bool $validate = false; 

    /**
     * Email Priority. 1 = highest. 5 = lowest. 3 = normal
     */
    public int $priority = 3;

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $CRLF = "\r\n";

    /**
     * Newline character. (Use “\r\n” to comply with RFC 822)
     */
    public string $newline = "\r\n";

    /**
     * Enable BCC Batch Mode.
     */
    public bool $BCCBatchMode = false;

    /**
     * Number of emails in each BCC batch
     */
    public int $BCCBatchSize = 200;

    /**
     * Enable notify message from server
     */
    public bool $DSN = false;
}
