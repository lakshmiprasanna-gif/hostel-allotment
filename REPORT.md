# Hostel allotment request (BCSL504, Assignment 2, Question 3)
Name: ______  USN: ______

## Aim
To build and host a web application that accepts a hostel allotment request, validates it, and displays an allotment request slip.

## Form fields
| Field | Type |
|---|---|
| Name, USN, guardian name, relation | text |
| Email | email |
| Phone, guardian phone | tel |
| Password, confirm password | password |
| Date of birth, joining date | date |
| Branch, room type | drop-down |
| Gender, mess preference | radio |
| Facilities, rules agreement | checkbox |
| Home address | text area |

## Validation rules (checked in JavaScript and PHP)
- All fields except facilities are required
- Valid email; 10-digit phone starting 6-9
- Guardian phone differs from student phone
- Password at least 8 characters and matching
- Age at least 16; joining date not in the past

## jQuery/Ajax
Fees load from data/fees.json with getJSON(); the total updates instantly.

## Screenshots
(form, error messages, output slip)

## Code listing
(paste index.html, style.css, script.js, submit.php, fees.json)

## Live link
______
