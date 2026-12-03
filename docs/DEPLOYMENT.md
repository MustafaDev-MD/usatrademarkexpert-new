# Hostinger Deployment

## How deployment runs

The GitHub Actions workflow in `.github/workflows/deploy.yml` runs after every push to `main`. It connects to Hostinger over SSH, changes to the website directory, fetches the public GitHub repository, and resets the server checkout to `origin/main`.

The deployment directory is:

```text
~/domains/limitless-palegoldenrod-salmon-80.hostingersite.com/public_html
```

The workflow initializes a Git checkout in that directory if `.git` does not exist. Later runs update the existing checkout.

## Required GitHub Actions secrets

In the repository, open **Settings → Secrets and variables → Actions** and add:

| Secret | Value |
| --- | --- |
| `HOST` | Hostinger SSH hostname or IP address |
| `USERNAME` | SSH account username |
| `SSH_KEY` | Private key authorized for that SSH account |
| `PORT` | Hostinger SSH port |

Store private key contents only in the repository secret. Do not add credentials to the workflow file or commit them to the repository.

## Requirements and deployment behavior

- The Hostinger account must allow SSH connections with the configured key and port.
- The deployment user must be able to write in the target `public_html` directory.
- The GitHub repository must be fetchable from Hostinger using the HTTPS URL configured in the workflow.
- The server must provide `bash` and `git`.
- `git reset --hard origin/main` replaces tracked server files with the repository version. Do not keep server-only edits to tracked files in `public_html`.
- The workflow currently deploys the whole repository into `public_html`, including `config/`, `includes/`, `templates/`, and `docs/`.

## SMTP form email

All website enquiry forms submit to `form-submit.php`. The endpoint validates required fields, email and phone values, checks the session token and spam honeypot, then sends a branded notification to the configured inbox and a receipt email to the visitor.

1. Create a mailbox for the website in Hostinger Email.
2. Copy `.env.example` to `.env` in `public_html` and enter the mailbox address and password. Keep `.env` out of Git; `.gitignore` excludes it and `.htaccess` denies web requests for it.
3. Set `MAIL_TO_ADDRESS` to the mailbox that should receive enquiries. The default is `legal@usatrademarkexpert.com`.
4. Install the Composer dependencies with `composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader`. The Hostinger deploy workflow runs this after updating the repository so PHPMailer is available.
5. Submit a test enquiry from the contact page and confirm both the notification and visitor receipt arrive.

The default SMTP settings are `smtp.hostinger.com`, port `465`, SSL. Use port `587` and `SMTP_ENCRYPTION=tls` if Hostinger instructs you to switch to STARTTLS. Use the full mailbox address as `SMTP_USERNAME` and its mailbox password as `SMTP_PASSWORD`. Hostinger lists the mailbox's connection settings under **Emails → Manage → Connect Apps & Devices**.

The current deployment workflow preserves an ignored, server-only `.env` across `git reset --hard` deployments. Never commit real SMTP credentials. If credentials are missing or email sending fails, the form reports an error instead of showing a false success message.

## Troubleshooting

### `fatal: not a git repository`

The workflow initializes Git when `.git` is missing. Confirm the latest workflow version is on `main` and that the SSH account can create `.git` in `public_html`.

### `Permission denied` during SSH

Check the `HOST`, `USERNAME`, `SSH_KEY`, and `PORT` secrets. Confirm the public key is authorized for the Hostinger SSH account and the SSH service is enabled.

### Git fetch fails

Confirm Hostinger can reach GitHub over HTTPS and that the repository URL is correct. If the repository becomes private, configure server-side GitHub read access before deploying.

### A PHP startup warning appears

Hostinger may print warnings from shell startup files such as `.bashrc`. The workflow runs its deployment commands in a no-profile Bash process. Treat a startup warning separately from the final command's exit code; the `fatal` or `Process exited` line identifies the failing deployment command.
