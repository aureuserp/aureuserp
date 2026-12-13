# recruitments HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

- No plugin route files found. UI may be registered entirely through Filament.

## Controllers and endpoint effects

- No plugin HTTP controllers found.

## Form Request writable fields

- No plugin Form Request classes found.

## JSON Resource fields

- `src/Http/Resources/V1/ApplicantCategoryResource.php`: `id`, `name`, `color`, `creator_id`, `created_at`, `updated_at`, `creator`
- `src/Http/Resources/V1/ApplicantResource.php`: `id`, `email_cc`, `priority`, `salary_proposed_extra`, `salary_expected_extra`, `applicant_properties`, `applicant_notes`, `is_active`, `create_date`, `date_closed`, `date_opened`, `date_last_stage_updated`, `refuse_date`, `probability`, `salary_proposed`, `salary_expected`, `delay_close`, `state`, `application_status`, `source_id`, `medium_id`, `candidate_id`, `stage_id`, `last_stage_id`, `company_id`, `recruiter_id`, `job_id`, `department_id`, `refuse_reason_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `source`, `medium`, `candidate`, `stage`, `lastStage`, `company`, `recruiter`, `job`, `department`, `refuseReason`, `creator`, `interviewer`
- `src/Http/Resources/V1/CandidateResource.php`: `id`, `message_bounced`, `email_cc`, `name`, `email_from`, `priority`, `phone`, `linkedin_profile`, `availability_date`, `candidate_properties`, `is_active`, `company_id`, `partner_id`, `degree_id`, `manager_id`, `employee_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `company`, `partner`, `degree`, `manager`, `employee`, `creator`, `categories`, `applications`
- `src/Http/Resources/V1/DegreeResource.php`: `id`, `name`, `sort`, `creator_id`, `created_at`, `updated_at`, `creator`
- `src/Http/Resources/V1/JobPositionResource.php`: `id`, `name`, `description`, `expected_employees`, `no_of_hired_employee`, `no_of_employee`, `date_from`, `date_to`, `address_id`, `manager_id`, `industry_id`, `recruiter_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `address`, `manager`, `industry`, `recruiter`, `creator`, `interviewers`
- `src/Http/Resources/V1/RefuseReasonResource.php`: `id`, `sort`, `name`, `template`, `is_active`, `creator_id`, `created_at`, `updated_at`, `creator`
- `src/Http/Resources/V1/StageResource.php`: `id`, `sort`, `is_default`, `name`, `legend_blocked`, `legend_done`, `legend_normal`, `requirements`, `fold`, `hired_stage`, `creator_id`, `created_at`, `updated_at`, `creator`
