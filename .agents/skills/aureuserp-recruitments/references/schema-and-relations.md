# recruitments schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `employees_job_positions`

- Defined/altered by: `database/migrations/tenant/2025_01_14_143102_add_columns_to_employees_job_positions_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('address_id')->nullable()->after('company_id')->comment('Job Location');`
- `$table->unsignedBigInteger('manager_id')->nullable()->after('address_id')->comment('Department Manager');`
- `$table->unsignedBigInteger('industry_id')->nullable()->after('manager_id')->comment('Partner Industry');`
- `$table->unsignedBigInteger('recruiter_id')->nullable()->after('industry_id')->comment('Recruiter');`
- `$table->integer('no_of_hired_employee')->nullable()->after('recruiter_id')->comment('No of Hired Employee');`
- `$table->timestamp('date_from')->nullable()->after('no_of_hired_employee')->comment('Date From');`
- `$table->timestamp('date_to')->nullable()->after('date_from')->comment('Date To');`
- `$table->foreign('address_id')->references('id')->on('partners_partners')->onDelete('set null');`
- `$table->foreign('manager_id')->references('id')->on('employees_employees')->onDelete('set null');`
- `$table->foreign('industry_id')->references('id')->on('partners_industries')->onDelete('set null');`
- `$table->foreign('recruiter_id')->references('id')->on('users')->onDelete('set null');`

### Foreign-key links

- `address_id` -> `partners_partners.id` with `->onDelete('set null')`
- `manager_id` -> `employees_employees.id` with `->onDelete('set null')`
- `industry_id` -> `partners_industries.id` with `->onDelete('set null')`
- `recruiter_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/employees/src/EmployeeServiceProvider.php`
- `plugins/webkul/employees/src/Models/EmployeeJobPosition.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_applicant_applicant_categories`

- Defined/altered by: `database/migrations/tenant/2025_01_13_075926_create_recruitments_applicant_applicant_categories_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('applicant_id')->nullable();`
- `$table->unsignedBigInteger('category_id')->nullable();`
- `$table->foreign('applicant_id')->references('id')->on('recruitments_applicants')->onDelete('cascade');`
- `$table->foreign('category_id')->references('id')->on('recruitments_applicant_categories')->onDelete('cascade');`

### Foreign-key links

- `applicant_id` -> `recruitments_applicants.id` with `->onDelete('cascade')`
- `category_id` -> `recruitments_applicant_categories.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Filament/Clusters/Applications/Resources/ApplicantResource/Schemas/ApplicantForm.php`
- `plugins/webkul/recruitments/src/Models/Applicant.php`
- `plugins/webkul/recruitments/src/Models/ApplicantApplicantCategory.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_applicant_categories`

- Defined/altered by: `database/migrations/tenant/2025_01_09_095909_create_recruitments_applicant_categories_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('name')->comment('Name');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Models/ApplicantCategory.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_applicant_interviewers`

- Defined/altered by: `database/migrations/tenant/2025_01_13_072547_create_recruitments_applicant_interviewers_table.php`

### Column, key, and index definitions

- `$table->foreignId('applicant_id')->constrained('recruitments_applicants')->cascadeOnDelete();`
- `$table->foreignId('interviewer_id')->constrained('users')->cascadeOnDelete();`

### Foreign-key links

- `applicant_id` -> `recruitments_applicants` with `->cascadeOnDelete()`
- `interviewer_id` -> `users` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Filament/Clusters/Applications/Resources/ApplicantResource/Schemas/ApplicantForm.php`
- `plugins/webkul/recruitments/src/Models/Applicant.php`
- `plugins/webkul/recruitments/src/Models/ApplicantInterviewer.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_applicants`

- Defined/altered by: `database/migrations/tenant/2025_01_10_115422_create_recruitments_applicants_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('source_id')->nullable()->constrained('utm_sources')->nullOnDelete();`
- `$table->foreignId('medium_id')->nullable()->constrained('utm_mediums')->nullOnDelete();`
- `$table->foreignId('candidate_id')->constrained('recruitments_candidates')->restrictOnDelete();`
- `$table->foreignId('stage_id')->nullable()->constrained('recruitments_stages')->restrictOnDelete();`
- `$table->foreignId('last_stage_id')->nullable()->constrained('recruitments_stages')->nullOnDelete();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('recruiter_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->foreignId('job_id')->nullable()->constrained('employees_job_positions')->nullOnDelete();`
- `$table->foreignId('department_id')->nullable()->constrained('employees_departments')->nullOnDelete();`
- `$table->foreignId('refuse_reason_id')->nullable()->constrained('recruitments_refuse_reasons')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('email_cc')->nullable()->comment('Email CC');`
- `$table->string('priority')->nullable()->default(0)->comment('Evaluation');`
- `$table->string('salary_proposed_extra')->nullable()->comment('Salary Proposed Extra');`
- `$table->string('salary_expected_extra')->nullable()->comment('Salary Expected Extra');`
- `$table->json('applicant_properties')->nullable()->comment('Applicant Properties');`
- `$table->text('applicant_notes')->nullable()->comment('Applicant Notes');`
- `$table->boolean('is_active')->default(false)->comment('Active Status');`
- `$table->string('state')->nullable()->comment('Applicant State');`
- `$table->timestamp('create_date')->nullable()->comment('Applied On');`
- `$table->timestamp('date_closed')->nullable()->comment('Hired Date');`
- `$table->timestamp('date_opened')->nullable()->comment('Assigned');`
- `$table->timestamp('date_last_stage_updated')->nullable()->comment('Last Stage Updated');`
- `$table->timestamp('refuse_date')->nullable()->comment('Refused Date');`
- `$table->decimal('probability', 15, 4)->nullable()->default(0)->comment('Probability');`
- `$table->decimal('salary_proposed', 15, 4)->nullable()->default(0)->comment('Salary Proposed');`
- `$table->decimal('salary_expected', 15, 4)->nullable()->default(0)->comment('Salary Expected');`
- `$table->decimal('delay_close', 15, 4)->nullable()->default(0)->comment('Delay Close');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `source_id` -> `utm_sources` with `->nullOnDelete()`
- `medium_id` -> `utm_mediums` with `->nullOnDelete()`
- `candidate_id` -> `recruitments_candidates` with `->restrictOnDelete()`
- `stage_id` -> `recruitments_stages` with `->restrictOnDelete()`
- `last_stage_id` -> `recruitments_stages` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `recruiter_id` -> `users` with `->nullOnDelete()`
- `job_id` -> `employees_job_positions` with `->nullOnDelete()`
- `department_id` -> `employees_departments` with `->nullOnDelete()`
- `refuse_reason_id` -> `recruitments_refuse_reasons` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ListApplicants.php`
- `plugins/webkul/recruitments/src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ListCandidates.php`
- `plugins/webkul/recruitments/src/Models/Applicant.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_candidate_applicant_categories`

- Defined/altered by: `database/migrations/tenant/2025_01_10_045048_create_recruitments_candidate_applicant_categories_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('candidate_id')->nullable();`
- `$table->unsignedBigInteger('category_id')->nullable();`
- `$table->foreign('candidate_id')->references('id')->on('recruitments_candidates')->onDelete('cascade');`
- `$table->foreign('category_id')->references('id')->on('recruitments_applicant_categories')->onDelete('cascade');`

### Foreign-key links

- `candidate_id` -> `recruitments_candidates.id` with `->onDelete('cascade')`
- `category_id` -> `recruitments_applicant_categories.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Models/Candidate.php`
- `plugins/webkul/recruitments/src/Models/CandidateApplicantCategory.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_candidate_skills`

- Defined/altered by: `database/migrations/tenant/2025_01_10_082944_create_recruitments_candidate_skills_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('candidate_id')->constrained('recruitments_candidates')->onDelete('cascade');`
- `$table->foreignId('skill_id')->constrained('employees_skills')->onDelete('restrict');`
- `$table->foreignId('skill_level_id')->constrained('employees_skill_levels')->onDelete('restrict');`
- `$table->foreignId('skill_type_id')->constrained('employees_skill_types')->onDelete('restrict');`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->onDelete('set null');`
- `$table->timestamps();`

### Foreign-key links

- `candidate_id` -> `recruitments_candidates` with `->onDelete('cascade')`
- `skill_id` -> `employees_skills` with `->onDelete('restrict')`
- `skill_level_id` -> `employees_skill_levels` with `->onDelete('restrict')`
- `skill_type_id` -> `employees_skill_types` with `->onDelete('restrict')`
- `creator_id` -> `users` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Models/CandidateSkill.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_candidates`

- Defined/altered by: `database/migrations/tenant/2025_01_09_125852_create_recruitments_candidates_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('message_bounced')->nullable()->default(0)->comment('Message Bounced');`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('partner_id')->nullable()->constrained('partners_partners')->nullOnDelete();`
- `$table->foreignId('degree_id')->nullable()->constrained('recruitments_degrees')->nullOnDelete();`
- `$table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->foreignId('employee_id')->nullable()->constrained('employees_employees')->nullOnDelete();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->string('email_cc')->nullable()->comment('Email CC');`
- `$table->string('name')->nullable()->comment('Partner Name');`
- `$table->string('email_from')->nullable()->comment('Email From');`
- `$table->string('phone')->nullable()->comment('Partner Phone');`
- `$table->string('linkedin_profile')->nullable()->comment('Linkedin Profile');`
- `$table->integer('priority')->nullable()->default(0)->comment('Priority');`
- `$table->date('availability_date')->nullable()->comment('Availability Date');`
- `$table->json('candidate_properties')->nullable()->comment('Candidate Properties');`
- `$table->boolean('is_active')->nullable()->default(1)->comment('Is Active');`
- `$table->string('color')->nullable()->comment('Color');`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `degree_id` -> `recruitments_degrees` with `->nullOnDelete()`
- `manager_id` -> `users` with `->nullOnDelete()`
- `employee_id` -> `employees_employees` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Filament/Clusters/Applications/Resources/ApplicantResource/Pages/ListApplicants.php`
- `plugins/webkul/recruitments/src/Filament/Clusters/Applications/Resources/CandidateResource/Pages/ListCandidates.php`
- `plugins/webkul/recruitments/src/Models/Candidate.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_degrees`

- Defined/altered by: `database/migrations/tenant/2025_01_09_071817_create_recruitments_degrees_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->integer('sort')->default(0)->nullable()->comment('Sort Order');`
- `$table->string('name')->comment('Name');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Models/Degree.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_job_position_interviewers`

- Defined/altered by: `database/migrations/tenant/2025_01_16_081327_create_recruitments_job_position_interviewers_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('job_position_id');`
- `$table->unsignedBigInteger('user_id');`
- `$table->foreign('job_position_id')->references('id')->on('employees_job_positions')->onDelete('cascade');`
- `$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');`

### Foreign-key links

- `job_position_id` -> `employees_job_positions.id` with `->onDelete('cascade')`
- `user_id` -> `users.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Filament/Clusters/Configurations/Resources/JobPositionResource/Schemas/JobPositionForm.php`
- `plugins/webkul/recruitments/src/Models/JobPosition.php`
- `plugins/webkul/recruitments/src/Models/JobPositionInterviewer.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_refuse_reasons`

- Defined/altered by: `database/migrations/tenant/2025_01_09_082748_create_recruitments_refuse_reasons_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();`
- `$table->integer('sort')->default(0)->comment('Sort order');`
- `$table->string('name');`
- `$table->string('template')->nullable()->comment('Template');`
- `$table->boolean('is_active')->default(true)->comment('Active Status');`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Models/RefuseReason.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_stages`

- Defined/altered by: `database/migrations/tenant/2025_01_06_133002_create_recruitments_stages_table.php`, `database/migrations/tenant/2025_01_14_080159_add_is_default_column_stages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable()->comment('Sort order of the stage');`
- `$table->unsignedBigInteger('creator_id')->nullable();`
- `$table->string('name')->comment('Name of the stage');`
- `$table->string('legend_blocked')->comment('Legend for blocked applications');`
- `$table->string('legend_done')->comment('Legend for done applications');`
- `$table->string('legend_normal')->comment('Legend for normal applications');`
- `$table->text('requirements')->nullable()->comment('Requirements for the stage');`
- `$table->string('hired_stage')->nullable()->comment('Stage to move the application to when hired');`
- `$table->boolean('fold')->default(false)->comment('Whether the stage is folded');`
- `$table->foreign('creator_id')->references('id')->on('users')->onDelete('set null');`
- `$table->timestamps();`
- `$table->boolean('is_default')->default(false)->comment('Is Default')->after('id');`

### Foreign-key links

- `creator_id` -> `users.id` with `->onDelete('set null')`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Models/Stage.php`
- `plugins/webkul/recruitments/src/Models/StageJob.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

## `recruitments_stages_jobs`

- Defined/altered by: `database/migrations/tenant/2025_01_07_053021_create_recruitments_stages_jobs_table.php`

### Column, key, and index definitions

- `$table->unsignedBigInteger('stage_id')->nullable()->comment('Stage ID');`
- `$table->unsignedBigInteger('job_id')->nullable()->comment('Job ID');`
- `$table->foreign('stage_id')->references('id')->on('recruitments_stages')->onDelete('cascade');`
- `$table->foreign('job_id')->references('id')->on('employees_job_positions')->onDelete('cascade');`

### Foreign-key links

- `stage_id` -> `recruitments_stages.id` with `->onDelete('cascade')`
- `job_id` -> `employees_job_positions.id` with `->onDelete('cascade')`

### Code touching this table directly

- `plugins/webkul/recruitments/src/Models/Stage.php`
- `plugins/webkul/recruitments/src/Models/StageJob.php`
- `plugins/webkul/recruitments/src/RecruitmentServiceProvider.php`

# Model map

## `ActivityPlan`

- File: `src/Models/ActivityPlan.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `ActivityType`

- File: `src/Models/ActivityType.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Applicant`

- File: `src/Models/Applicant.php`
- Explicit table: `recruitments_applicants`
- Relationships:
  - `source()` - BelongsTo -> UTMSource
  - `medium()` - BelongsTo -> UTMMedium
  - `candidate()` - BelongsTo -> Candidate
  - `skills()` - HasManyThrough
  - `stage()` - BelongsTo -> Stage
  - `lastStage()` - BelongsTo -> Stage via `last_stage_id`
  - `company()` - BelongsTo -> Company
  - `recruiter()` - BelongsTo -> User via `recruiter_id`
  - `job()` - BelongsTo -> JobPosition via `job_id`
  - `department()` - BelongsTo -> Department
  - `refuseReason()` - BelongsTo -> RefuseReason
  - `creator()` - BelongsTo -> User via `creator_id`

## `ApplicantApplicantCategory`

- File: `src/Models/ApplicantApplicantCategory.php`
- Explicit table: `recruitments_applicant_applicant_categories`
- Relationships: none declared in this class.

## `ApplicantCategory`

- File: `src/Models/ApplicantCategory.php`
- Explicit table: `recruitments_applicant_categories`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `ApplicantInterviewer`

- File: `src/Models/ApplicantInterviewer.php`
- Explicit table: `recruitments_applicant_interviewers`
- Relationships: none declared in this class.

## `Candidate`

- File: `src/Models/Candidate.php`
- Explicit table: `recruitments_candidates`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `skills()` - HasMany -> CandidateSkill via `candidate_id`

## `CandidateApplicantCategory`

- File: `src/Models/CandidateApplicantCategory.php`
- Explicit table: `recruitments_candidate_applicant_categories`
- Relationships: none declared in this class.

## `CandidateSkill`

- File: `src/Models/CandidateSkill.php`
- Explicit table: `recruitments_candidate_skills`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Degree`

- File: `src/Models/Degree.php`
- Explicit table: `recruitments_degrees`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `Department`

- File: `src/Models/Department.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `EmploymentType`

- File: `src/Models/EmploymentType.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `JobByPosition`

- File: `src/Models/JobByPosition.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `JobPosition`

- File: `src/Models/JobPosition.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `address()` - BelongsTo -> Partner via `address_id`
  - `manager()` - BelongsTo -> Employee via `manager_id`
  - `recruiter()` - BelongsTo -> User via `recruiter_id`
  - `industry()` - BelongsTo -> Industry via `industry_id`

## `JobPositionInterviewer`

- File: `src/Models/JobPositionInterviewer.php`
- Explicit table: `recruitments_job_position_interviewers`
- Relationships: none declared in this class.

## `RefuseReason`

- File: `src/Models/RefuseReason.php`
- Explicit table: `recruitments_refuse_reasons`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `SkillType`

- File: `src/Models/SkillType.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Stage`

- File: `src/Models/Stage.php`
- Explicit table: `recruitments_stages`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`

## `StageJob`

- File: `src/Models/StageJob.php`
- Explicit table: `recruitments_stages_jobs`
- Relationships: none declared in this class.

## `UTMMedium`

- File: `src/Models/UTMMedium.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `UTMSource`

- File: `src/Models/UTMSource.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

