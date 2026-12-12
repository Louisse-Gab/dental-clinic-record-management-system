# DENTALLY: Dental Clinic Record Management System

A Laravel 13 web application for a dental clinic. It keeps patient records, dentists,
appointments and treatment records, with role-based portals for the **Admin**, **Dentist**
and **Employee**, and an activity log of every action.

## Tech stack

- Laravel 13 (PHP 8.4), MVC with Eloquent ORM and migrations
- Laravel Jetstream + Fortify (Livewire stack) for login, sign-up, profile and two-factor authentication
- Blade templates + Tailwind CSS 3 (responsive: mobile, tablet, desktop). See `DESIGN-SYSTEM.md`
- MySQL / MariaDB

## Roles

| Role | Portal | Can do |
|---|---|---|
| Admin | `/admin/login` | Add, edit, view and delete everything: patients, appointments, treatment records, dentists, users (approve or reject sign-ups) and view the logs |
| Dentist | `/dentist/login` | Add, edit and view patients and appointments, and **complete their own visits** (Complete Visit / Reopen Visit); add, edit and view **their own** treatment records (no access to Users, Dentists, Logs) |
| Employee | `/employee/login` | Add and view patients, add appointments (and see the schedule) |

Dentists and employees can sign up from their portal; the admin approves the account before the first login.

## Demo accounts (created by the seeder)

| Role | Username | Password |
|---|---|---|
| Admin (test account) | `admin` | `Admin@12345` |
| Employee (test account) | `employee` | `Employee@12345` |
| Dentist: Dr. Louisse Lizen | `louisse@dentist` | `Dentist@12345` |
| Dentist: Dr. Lewis Gecarane | `lewis@dentist` | `Dentist@12345` |
| Dentist: Dr. Jester Trinidad | `jester@dentist` | `Dentist@12345` |
| Dentist: Dr. Vincent Juvida | `vincent@dentist` | `Dentist@12345` |

You can also log in with the email: `admin@dentally.test`, `employee@dentally.test`, `louisse@dentally.test`, and so on. New dentist sign-ups get a username in the same `name@dentist` format.

## Folder structure (Laravel MVC)

```
app/
  Http/Controllers/     PatientController, DentistController, AppointmentController,
                        TreatmentRecordController, UserController, LogController,
                        DashboardController, Auth/PortalController
  Http/Middleware/      EnsureUserHasRole (role:admin,...), EnsureAccountIsActive, SecurityHeaders
  Support/BackLink.php  "Back to ..." buttons return to the page the user came from
  Models/               Patient, Dentist, Appointment, TreatmentRecord, User, ActivityLog (logs table)
  Actions/Fortify/      sign-up, profile and password rules
config/clinic.php       portals, menu modules and what each role can do
database/migrations/    every table (users, logs, patients, dentists, appointments, treatment_records, ...)
database/seeders/       demo accounts and sample records
resources/views/        Blade views per module + shared components, error pages
routes/web.php          all routes, grouped by role
deploy/                 files used to publish the site on InfinityFree
public/uploads/dentists dentist photos (uploaded by the admin in Dentists)
```

## Run it locally (XAMPP)

1. Start Apache and MySQL in XAMPP. In phpMyAdmin create a database named `dentally`.
2. In the project folder:
   ```
   composer install
   npm install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate:fresh --seed
   npm run build
   php artisan serve
   ```
3. Open http://localhost:8000.

## Deploying to InfinityFree

InfinityFree has no terminal, Composer or Node, so everything is prepared on your computer first.

1. **Build the assets**: `npm run build` (creates `public/build`; never upload while `npm run dev` is running).
2. **Prepare the database**: run `php artisan migrate:fresh --seed` locally, then in XAMPP phpMyAdmin
   select the `dentally` database → **Export** → Quick → SQL. This gives you `dentally.sql`
   (it contains only the tables, which is what InfinityFree's phpMyAdmin expects).
3. **Make the upload folder**: `php deploy/build-package.php`
   This creates `..\dentally-infinityfree` with production-only packages, a root `.htaccess`
   that serves the `public` folder, and a `.env` with a fresh app key.
4. **Create the database online**: InfinityFree control panel → MySQL Databases → create one.
   Open its phpMyAdmin → **Import** → choose `dentally.sql`.
5. **Fill in `.env`** inside `dentally-infinityfree`: replace the 5 `CHANGE-ME` values:
   `APP_URL` (your https site address) and `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   from the MySQL Databases page. Keep the quotes around the password; don't leave any `CHANGE-ME`.
6. **Upload**: with FileZilla (FTP details are in the control panel) upload *everything inside*
   `dentally-infinityfree` (including `.htaccess` and `.env`) into the `htdocs` folder.
   Delete InfinityFree's default `index2.html` from `htdocs` if it is there.
7. **Turn on HTTPS**: control panel → Free SSL Certificates, then open your site with `https://`.

If you see a 500 error, temporarily set `APP_DEBUG=true` in `.env` to read the message, then set it back to `false`.
