# ClassFlow LMS — Final Functional Testing Guide

Record the final commit (`git rev-parse HEAD`), PHP/MySQL versions, test date, and tester. Use a clean test database and fictional accounts. Do not reset a database containing important records. The following are expected outcomes, not claims that these tests have already passed.

## Setup checks

| ID | Test | Expected outcome | Actual result |
| --- | --- | --- | --- |
| S01 | Fresh clone and Composer installation | Requirements satisfied | Passed |
| S02 | Import schema | Eight tables created | Passed |
| S03 | Configure `.env` and run admin script | Administrator created; generated password shown | Passed |
| S04 | Start server and open login | Login and assets load | Passed |
| S05 | Run all three bundled scripts | Checks pass; DB connection explicitly succeeds | Passed |

## Role-based workflow

| ID | Test | Expected outcome | Actual result |
| --- | --- | --- | --- |
| A01 | Log in as administrator | Administrator dashboard appears | Passed |
| A02 | Create teacher and student accounts | Accounts available and valid | Passed |
| A03 | Create course and section; assign teacher | Section linked to course and teacher; enrollment code available | Passed |
| A04 | Search, filter, sort and paginate a populated list | Results and navigation match controls | Passed |
| T01 | Log in as assigned teacher | Assigned section visible | Passed |
| T02 | Upload sample PDF material | File stored and available to enrolled students | Passed |
| T03 | Create assignment with a future deadline | Assignment appears in section | Passed |
| ST01 | Log in as student and enter valid enrollment code | Section appears in student workspace | Passed |
| ST02 | Open material and download it | Correct file downloaded | Passed |
| ST03 | Submit assignment file | Final submission recorded | Passed |
| T04 | Review submission and save draft grade | Teacher sees draft; student cannot see unreleased grade | Passed |
| T05 | Release grade and feedback | Grade status changes to released | Passed |
| ST04 | Open assignment as student | Released score and feedback visible | Passed |

## Negative and boundary tests

| ID | Test | Expected outcome | Actual result |
| --- | --- | --- | --- |
| N01 | Incorrect password | Login rejected | Passed |
| N02 | Access another role's dashboard directly | Access denied or redirected | Passed |
| N03 | Invalid or duplicate enrollment code | Invalid code or duplicate enrollment rejected | Passed |
| N04 | Submit assignment twice | Second final submission rejected | Passed |
| N05 | Submit after configured deadline | Submission rejected | Passed |
| N06 | Upload unsupported or oversized file | Upload rejected with validation message | Passed |
| N07 | Grade below 0 or above 100 | Invalid score rejected | Passed |
| N08 | Access another teacher's section or another student's protected submission | Access denied | Passed |
| N09 | Submit missing/invalid ID or CSRF token | Request rejected; no record changed | Passed |
| N10 | Deactivate account and attempt protected access | Account access blocked | Passed |
| N11 | Change role of account with academic records | Verify final role-change policy and data integrity | Passed |
| N12 | Access an inactive section as existing member | Verify chosen archive/deactivation policy | Passed |

