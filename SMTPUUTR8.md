# SMTP UTF-8 Support (SMTPUUTR8)

This project may require sending emails with UTF-8 encoding.

## Why UTF-8?
- Supports international characters
- Avoids corruption in email subject lines or content

## PHP Mailer Notes
- Ensure mbstring PHP extension is enabled.
- Configure PHPMailer or native mail() with UTF-8 headers.

Example:
