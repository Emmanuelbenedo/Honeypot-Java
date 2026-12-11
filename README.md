# Auth Honeypot

A minimal **PHP authentication system** (login + registration) protected by a **Java honeypot** that traps brute-force attempts and scanners by serving fake data.

> **Educational project.** Use it only on servers you own. Not production-ready as is.

## Features

- Secure registration and login (`password_hash` / `password_verify`)
- SQL injection protection (prepared statements)
- Session-based access control
- Failed-login tracking per IP
- Java honeypot that:
  - exposes decoy endpoints (`/.env`, `/phpmyadmin`, `/admin`, `/login.php`...)
  - slows attackers down with a progressive delay (tarpit)
  - returns fake credentials and fake user data
  - logs every request as JSON (`honeypot.log`)

## How it works

```
User ──► login.php ──► normal login
                │
                └─ 10 failed attempts in 10 min
                          │
                          ▼
Attacker ───────► Honeypot (Java, port 8081) ──► fake data + logs
```

## Project structure

```
├── database.sql     # MySQL schema (users, login_attempts)
├── login.php        # Login + failed-attempt counter
├── register.php     # Registration
├── index.php        # Protected page
├── style.css
├── Honeypot.java    # Standalone honeypot server
└── LICENSE
```

## Requirements

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP 8+)
- Java JDK 11+

## Installation

1. **Clone or download** this repository into your `htdocs` folder.
2. Start **Apache** and **MySQL** in XAMPP.
3. Open **phpMyAdmin** → **SQL** tab → paste and run `database.sql`.
4. Compile and start the honeypot:
   ```bash
   javac Honeypot.java
   java Honeypot
   ```
5. Open `http://localhost/auth-honeypot/login.php`.

## Testing the honeypot

1. Register an account, then log in with a wrong password repeatedly.
2. After 10 failures, you are redirected to the honeypot login (`localhost:8081`).
3. Try `http://localhost:8081/.env` to see the decoy file.
4. Check `honeypot.log` to see what was recorded.

> To test faster, change `>= 10` to `>= 3` in `login.php`.

##  About the fake credentials

Values such as `Winter2026!` or `sk_live_FAKE000000000000` in `Honeypot.java` are **decoys**, not real leaked secrets. Never put real data in the honeypot.

## Known limitations

- The redirect to `localhost:8081` is visible. In production, use a reverse proxy (Nginx/Caddy) to route suspicious IPs transparently.
- Behind a proxy, read `X-Forwarded-For` (only from a trusted proxy) to get the real client IP.
- Run the honeypot **isolated** from your real database and files.
- Add CSRF protection and HTTPS before any real deployment.

## Contributing

Pull requests are welcome. For major changes, open an issue first.

## License

[LICENSE](LICENSE.md)
