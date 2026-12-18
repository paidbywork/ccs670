# ClassFlow LMS — Final Functional Testing Guide

Record the final commit (`git rev-parse HEAD`), PHP/MySQL versions, test date, and tester. Use a clean test database and fictional accounts. Do not reset a database containing important records. The following are expected outcomes, not claims that these tests have already passed.

## Setup checks

| ID | Test | Expected outcome | Actual result |
| --- | --- | --- | --- |
| S01 | Fresh clone and Composer installation | Requirements satisfied | Pending |
| S02 | Import schema | Eight tables created | Pending |
| S03 | Configure `.env` and run admin script | Administrator created; generated password shown | Pending |
| S04 | Start server and open login | Login and assets load | Pending |
| S05 | Run all three bundled scripts | Checks pass; DB connection explicitly succeeds | Pending |

## Role-based workflow

| ID | Test | Expected outcome | Actual result |
| --- | --- | --- | --- |
| A01 | Log in as administrator | Administrator dashboard appears | Pending |
| A02 | Create teacher and student accounts | Accounts available and valid | Pending |
| A03 | Create course and section; assign teacher | Section linked to course and teacher; enrollment code available | Pending |
| A04 | Search, filter, sort and paginate a populated list | Results and navigation match controls | Pending |
| T01 | Log in as assigned teacher | Assigned section visible | Pending |
| T02 | Upload sample PDF material | File stored and available to enrolled students | Pending |
| T03 | Create assignment with a future deadline | Assignment appears in section | Pending |
| ST01 | Log in as student and enter valid enrollment code | Section appears in student workspace | Pending |
| ST02 | Open material and download it | Correct file downloaded | Pending |
| ST03 | Submit assignment file | Final submission recorded | Pending |
| T04 | Review submission and save draft grade | Teacher sees draft; student cannot see unreleased grade | Pending |
| T05 | Release grade and feedback | Grade status changes to released | Pending |
| ST04 | Open assignment as student | Released score and feedback visible | Pending |

## Negative and boundary tests

| ID | Test | Expected outcome | Actual result |
| --- | --- | --- | --- |
| N01 | Incorrect password | Login rejected | Pending |
| N02 | Access another role's dashboard directly | Access denied or redirected | Pending |
| N03 | Invalid or duplicate enrollment code | Invalid code or duplicate enrollment rejected | Pending |
| N04 | Submit assignment twice | Second final submission rejected | Pending |
| N05 | Submit after configured deadline | Submission rejected | Pending |
| N06 | Upload unsupported or oversized file | Upload rejected with validation message | Pending |
| N07 | Grade below 0 or above 100 | Invalid score rejected | Pending |
| N08 | Access another teacher's section or another student's protected submission | Access denied | Pending |
| N09 | Submit missing/invalid ID or CSRF token | Request rejected; no record changed | Pending |
| N10 | Deactivate account and attempt protected access | Account access blocked | Pending |
| N11 | Change role of account with academic records | Verify final role-change policy and data integrity | Pending |
| N12 | Access an inactive section as existing member | Verify chosen archive/deactivation policy | Pending |

## Recording preparation

Use the same final commit for the walkthrough and the submitted GitHub link. Prepare demo accounts, an active course and section, sample materials, a future-dated assignment, and a sample submission. Capture the screenshots listed in README after the tests. Hide passwords, personal data, and unrelated browser tabs. Record any failed tests or intentionally unsupported behavior as limitations instead of marking them passed.
