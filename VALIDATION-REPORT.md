# Local Preparation Validation Report

**Project:** Online Second-Hand Marketplace  
**Student:** Nzigiyimana Eliezel  
**Registration number:** 224016687

## Checks completed during preparation

- PHP syntax check: all 24 PHP files passed `php -l`.
- JavaScript syntax check: `node --check public/js/app.js` passed.
- Required database deliverables: `database/schema.sql` and `database/seed.sql` are populated.
- Test documentation: `tests/test-plan.md` contains more than 10 functional, negative, security, and authorization test cases.
- GitHub/LMS instructions and a short demo outline are included in `README.md`.

## Checks not completed here

The preparation environment does not have a PDO database driver installed (`PDO::getAvailableDrivers()` returned an empty list). Therefore, the MySQL schema was not imported here and database-backed workflows were not integration-tested in this environment. The student must import the SQL files into their own XAMPP/phpMyAdmin MySQL instance and run the test plan before reporting those tests as passed.

The student must also capture genuine screenshots and record a 2–3 minute demo video or prepare for the live demo after running the website locally.
