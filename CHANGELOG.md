# 🚀 CHANGELOG — v1.8.2

### ✨ Improvements

* Upgraded Filament to 5.12.7, Laravel to 13.50.0 and Livewire to 4.4.14, with updated PHP and npm dependencies (Guzzle, Symfony, axios, Vite)

### 🐛 Fixes

* [Security] - Exported CSV and Excel files now escape cell values that start with a formula character, so a record value cannot run as a spreadsheet formula
* [Security] - CRM Kanban card actions and the Convert to Opportunity action now resolve only the record they were opened for
* [Security] - Upgraded vulnerable npm build dependencies in the root project and plugins, including Vite 6, Tailwind CSS and axios, and removed unused packages
* [fixed] - Table column and infolist visibility checks no longer fail when the record is not yet loaded after the Filament upgrade
* [fixed] - Repeater table fields keep their key and exposed methods after the Filament upgrade

# 🚀 CHANGELOG — v1.8.1

### 🐛 Fixes

* [Security] - Password reset links are now built from `APP_URL` instead of the request host, so a forged `Host` or `X-Forwarded-Host` header cannot redirect the reset link
* [Security] - Payment Confirm, Reset to Draft, Cancel, Mark as Sent and Reject actions now require the payment update permission
* [Security] - Plugin install, uninstall and sync actions now require the plugin manager update, delete and create permissions
* [Security] - Generated invoice PDFs are now stored on the private disk and are no longer reachable through a public URL

# 🚀 CHANGELOG — v1.8.0

### 🧩 Features

* Added the CRM plugin with leads, opportunities, a Kanban sales pipeline, sales teams, quotations, and reports
* Added branding and theme customization: live theme preview, color palettes, and improved branding settings
* Added enhanced dashboards with themed widgets and animated charts
* Added nested Invoices and Bills tabs to customer and vendor pages, including POS invoices and bills
* Added permission descriptions and a masonry layout to the role form
* Added a Back Office link to the Barcode sidebar
* Added Activity Plan Templates, Skill Type and Project relations as record navigation tabs on view/edit pages

### ✨ Improvements

* Compact UI pass: plugin cards, table rows, attribute options repeater, employee and partner cards (corner checkbox), and vacant space cards (18 per page)
* Moved the add-quantity action to the page header
* Removed duplicate relationship sections and duplicate View/Edit header actions across resource pages
* Moved default sort to the table so group-by shows each group once
* Added a group summary loading skeleton and scoped invoice preview fonts
* Added horizontal scroll to the repeater table on overflow
* Moved the app menu scrollbar to the right screen edge at all zoom levels
* Consistent button hover text contrast in light and dark modes
* Added Point of Sale to the README

### 🐛 Fixes

* #1573 [fixed] - Accounting setup now reports failure instead of a false success
* #1671 [fixed] - Fixed issue #1671
* #1663 [fixed] - Fixed issue #1663
* #1662 [fixed] - Fixed issue #1662
* #1659 [fixed] - Fixed issue #1659
* [fixed] - Direct URL access to the incomplete Replenishment resource now returns 404
* [fixed] - Partner invoice and bill tabs now respect invoice permission and move-type scope, and show only when the Invoices or Accounting plugin is installed
* [fixed] - Credit notes and refunds open in their own resources from partner tabs
* [fixed] - Credit notes, refunds and child contact moves now show in the Invoices and Bills tabs
* [fixed] - Manufacturing work order group-by rows stay together
* [fixed] - Light preview modals in dark mode and plain date in group headers
* [fixed] - Collapsible groups, group checkbox alignment, validate spinner target, and todo unmount on error
* [fixed] - Partner name font size aligned with company name in print/preview, and header layout fixed
* [fixed] - Shimmer loading on vacant space cards

# 🚀 CHANGELOG — v1.7.0

### 🧩 Features

* Added a compact admin panel theme
* Added the Point of Sale (POS) plugin: registers and sessions, orders, refunds, payment methods, floors and tables for restaurant mode, and receipt printing
* Added price lists for sales orders
* Added quotation preview and PDF export with dark-mode styling
* Added manufacturing orders and corrected inventory adjustment counting in the Barcode plugin
* Added company ID validation on API writes so users can only write to their allowed companies
* Added success notifications to create/edit/delete actions across resources
* Added Invoice and Purchase dashboards with row navigation, clickable top bills and invoices, and foreign-currency amounts converted to the company currency

### ✨ Improvements

* Upgraded Filament packages from v5.7.6 to v5.10.2
* Hid soft-deleted products from product selections
* Required confirmation before deleting a product line in receipts
* Plugin install now runs migrations and seeders with `--force` and clears the settings cache
* Improved custom field validation handling
* Fixed price rules columns and the price list navigation layout
* Made the Lot on-hand quantity column sortable
* Removed the non-functional sort on the variant combinations column
* Added blog tag search and fixed blog search
* Added `asset_url` configuration to `config/app.php` for asset management
* Updated README and database configuration requirements
* Improved relationship queries to include soft-deleted records
* Added a Playwright issue-reporting workflow
* [Security] Blocked SVG uploads and dropped preserved filenames on the public disk
* [Security] Active-user check and throttling on API login attempts
* [Security] API tokens now expire and are revoked on password change
* [Security] Prevented invalid attributes in model mass assignment
* [Security] Escaped output to prevent stored XSS in payment term notes, quotation terms notes, Rule form/infolist location and operation names, holiday names, skill-type colors, and account-tag colors
* Added missing and corrected mismatched translation keys across 12 plugins

### 🐛 Fixes

* #1627 [fixed] - Exchange rate validation now accepts decimal values
* #1641 [fixed] - Product IN/OUT tab now shows the correct unit next to quantities
* #1638 [fixed] - BOM and Manufacturing Order costs are correct when a component's unit of measure differs from the product's cost unit
* #1630 [fixed] - POS sale of a lot-tracked product now completes the delivery and updates the lot's On-Hand Quantity
* #1615 [fixed] - Deleting the auto-generated Tax line no longer lets an unbalanced Journal Entry be posted
* #1614 [fixed] - Tax line in a manual Journal Entry is now saved with a Balance, so the Journal Items Balance total is correct
* #1519 [fixed] - Added quotation preview and PDF export with dark-mode styling
* #1612 [fixed] - Credit note created from an invoice now keeps the taxes on its invoice lines
* #1611 [fixed] - Manufacturing work orders no longer appear as Public Holidays in Time Off
* #1610 [fixed] - Overview calendar no longer drops the last day of a time-off request or hides half-day requests
* #1608 [fixed] - Time-off types set to "No Limit" are no longer refused when a request exceeds the employee's balance
* #1607 [fixed] - Recruitment dashboard chart and cards now respect the Job Position, Stages and Status filters
* #1597 [fixed] - Receipt of a lot-tracked product can be validated when "Locations" is turned off
* #1592 [fixed] - Opening a Buy or Manufacture rule no longer shows a 500 error page
* #1590 [fixed] - Reversing a manual journal entry now swaps debit and credit
* #1589 [fixed] - Reversing a manual journal entry no longer redirects to a 404 page
* #1587 [fixed] - Returning a receipt no longer switches the line to the product's default unit
* #1586 [fixed] - Journal entry created from a payment now uses the payment Memo as its Reference
* #1585 [fixed] - Return action no longer allows returning more than was received or ignoring quantities already returned
* #1581 [fixed] - Deleting a product category no longer shows a false "deleted successfully" notice
* #1577 [fixed] - Barcode number is now unique
* #1569 [fixed] - Fixed Purchase Order bill confirmation
* #1560 [fixed] - Searching a single digit in global search no longer crashes
* #1555 [fixed] - Fixed wrong Discount Amount display
* #1552 [fixed] - Deleting a Payment Term used on a Sales Order is now blocked with a warning
* #1549 [fixed] - Restoring a deleted Quotation no longer fails with a server error
* #1547 [fixed] - Branch address details now show on the Company view page
* #1546 [fixed] - Fixed "Stage Name" filter crash on Recruitment Stages
* #1545 [fixed] - Fixed "UOM" filter crash on Inventory Quantities
* #1544 [fixed] - Fixed "Created By" filter crash on Leave Types
* #1543 [fixed] - Fixed "Department" filter crash on Sales Activity Plans
* #1541 [fixed] - Product form no longer shows IDs in Account Properties for restricted companies
* #1538 [fixed] - Soft-deleted products no longer appear in Quantity Adjustments reporting
* #1535 [fixed] - Lot/Serial number is no longer required for quantity-tracked products
* #1533 [fixed] - Product list now shows the correct currency for companies with a different currency
* #1527 [fixed] - Fixed error when confirming a draft quotation containing a soft-deleted product
* #1526 [fixed] - Fixed exception when adjusting quantity of a soft-deleted product
* [fixed] - Fixed location selection error when creating an operation type with a disabled location
* [fixed] - Fixed division by zero in the Manufacturing work order duration
* [fixed] - Fixed NaN money values in the POS offline order history receipt
* [fixed] - Excluded draft moves from dashboard totals and fixed the invoiced label on invoice dashboard widgets
* [fixed] - Fixed `EmployeeFactory` writing values its columns do not accept
* [fixed] - Fixed Sales plugin contributions loading before the plugin is installed

# 🚀 CHANGELOG — v1.6.0

### 🧩 Features

* Added document/certificate resume attachments to the Employee resource, with a Resume & Skills infolist section
* Added translatable Pages and Posts for the Website plugin with a locale switcher (Spatie Translatable)
* Added a custom sequence feature for document numbering
* Added Employee/Customer/Vendor type filters to Partner-based resources
* Enhanced tax computation with custom tax formulas, batching logic, and validation
* Added French (fr) locale support, including Project plugin translations

### ✨ Improvements

* Refactored resource folder/file structure across all plugins for consistency
* Upgraded Filament packages to v5.7.6
* Increased Livewire `max_nesting_depth` from 10 to 30 to fix deeply nested repeater errors
* Removed SQLite from the local test/dev setup
* [Security] Escaped HTML entities in chatter change summaries to prevent XSS
* Refactored to use the Webkul `User` model instead of the base `App\Models\User`
* Added a show/hide toggle for password fields in the Edit User form
* Notify when a vendor's email is missing before sending purchase order emails
* Applied Pint code-style fixes across the codebase
* General code refactor

### 🐛 Fixes

* #1500 [fixed] - Prevented changing company currency after accounting entries already exist
* #1501 [fixed] - Setup process now asks for country/currency instead of always defaulting to a fixed USD company
* #1514 [fixed] - Fixed exception error when deleting an active currency
* #1497 [fixed] - Fixed currency conversion not working in RFQ / Purchase Order
* #1481 [fixed] - Fixed blank and mislabeled "Partner Bank Account" field in the Pay modal
* #1474 [fixed] - Fixed Employees plugin factories (infinite recursion, invalid enum value, nonexistent column)
* #1491 [fixed] - Fixed foreign key violation on `partners_partners.parent_id` when editing an Employee
* #1490 [fixed] - Fixed Saved Filter Views throwing a `LogicException` across list resources
* #1489 [fixed] - Missing Employee/Customer/Vendor type filters on Partner-based resources
* #1487 [fixed] - Restored missing Resume view section on the Employee resource
* #1478 [fixed] - Fixed payment state not updating after an invoice is paid
* #1187 [fixed] - Fixed product name being replaced by ID after creating variants
* #193 [fixed] - Added validation to prevent deleting attributes still in use by products
* #153 [fixed] - Fixed tax computation selection not updating input fields
* #1506 [fixed] - Fixed plugin installation failing on Windows
* #1485 [fixed] - Fixed SQL error during seeding by filtering partner attributes
* #1471 [fixed] - Fixed employee resume notification strings incorrectly referring to skill levels
* #792 [fixed] - Added a custom sequence feature to control invoice number/counter
* [fixed] - Fixed applicant categories listing error caused by sort-based reordering
* [fixed] - Fixed inventory dashboard issues
* [fixed] - Fixed several failing tests, including PostgreSQL compatibility and employee factories

# 🚀 CHANGELOG — v1.5.0

### 🧩 Features

* Added multi-company (multi-tenancy) support with company scoping, allowed-companies access control, cross-company transfer guards, and a company switcher
* Added Maintenance module
* Added Putaway Rules for inventory operations
* Added Time-off dashboard widget
* Added Inventory dashboard widgets
* Added quick "next transfer" navigation across chained inventory operations
* Added a system-wide command palette (Ctrl+K / Cmd+K) for keyboard-only search and navigation across records, pages, and actions
* Added native barcode scanning support (Barcode plugin)
* Added PostgreSQL database support
* Added Inventory Reporting cluster and UOM Category resource
* Added Filament database and email notifications for chatter activity (mentions, assignments, and record updates)
* Unified Settings pages across plugins
* Unified Product resource across plugins
* Implemented nested order resources (Deliveries, Invoices, Receipts, Bills under Orders)
* Added bulk lot/serial number generation
* Added consolidated Spanish (es) locale
* Added Brazilian Portuguese (pt-BR) locale
* Added Arabic localization for the Plugins resource
* Added branding settings and middleware for dynamic panel customization
* Added dashboard date-range filter widget
* Integrated custom fields functionality across Accounting, Products, Projects, Recruitment, Sales, Security, Time-off, Timesheets, and Website resources
* Blocked plugin uninstall when dependent plugins exist
* Added customer Portal Access management for partners (grant/revoke access, change or send portal password reset from the admin panel)

### ✨ Improvements

* Added `trustProxies` middleware for improved proxy handling
* Added Docker setup for the production environment
* Simplified Docker image publishing logic and enhanced tag handling
* Added Playwright tests for the Website plugin
* Added pull request template
* Updated README
* Removed redundant Arabic translation file
* General code refactor
* Added picking description to inventory operation moves
* Added reusable column-manager traits for repeaters
* Hardened `WarehouseFactory` to ensure unique warehouse names/codes
* Updated default company seeding and admin user setup on install
* Fixed failing test suite
* Enhanced availability check to include the WAITING state
* Dashboard date filters now default to the start of the year
* Removed a redundant redirect
* Upgraded Filament to v5.7.3
* Upgraded Filament to v5.7.1
* Added on-hand and forecasted quantity columns to the products table
* Added an excess-quantity tooltip to the return action form
* Added more test coverage
* Updated `IN_PROCESS` payment status color for consistency
* Added unit test coverage for the Accounting plugin
* Added unit test cases
* Refactored plugin navigation system
* Refactored settings retrieval into a centralized function
* Fixed duplicate DB queries in the plugin manager's `isPluginInstalled` check
* General performance optimization
* Removed stray comments
* Localized hardcoded UI strings in plugin resources and reports
* Refactored code and related fixes
* Refresh caches on plugin install/uninstall
* Refactored `ApplyBrandSettings` middleware
* Refactored branding asset URL handling
* Updated delivery and receipt status handling
* Added UOM suffix to the quantity field
* Removed unnecessary theme
* Added Help section
* Refactored quantity field handling, added insufficient-stock tooltip
* Refactored product repeater disabled condition
* Added view-page actions to match edit pages
* Added create-option form for customer selection in quotations
* Normalized path separators in `translations:check` for Windows
* Added component availability status for Manufacturing Orders and MO readiness
* Added Playwright tests for the Inventory plugin
* Fixed missing `timeout` command handling on macOS/Windows
* Added authorization policy for inventory move lines and page-level access control for the Barcode launch page
* Improved badge wrapping in the Partners table

### 🐛 Fixes

* #1459 [fixed] - Removed static title on Website homepage/view pages
* #1458 [fixed] - Fixed Website content and RichEditor rendering issue
* #1456 [fixed] - Fixed default Time-off leave types not being shared across companies
* #1455 [fixed] - Fixed Project milestone company filter
* #1454 [fixed] - Fixed chatter message sorting issue
* #1453 [fixed] - Fixed Employee reporting company filter
* #1452 [fixed] - Fixed bank account company scope issue
* #1451 [fixed] - Fixed duplicate records on the Project dashboard widgets
* #1448 [fixed] - Fixed chatter auto-scroll issue
* #1447 [fixed] - Issue #1445 resolved - Fixed print delivery slip issue
* #1444 [fixed] - Fixed Accounts plugin uninstallation issue
* #1443 [fixed] - [Security] Removed publicly accessible `adminer.php` database admin tool from the public directory
* #1245 [fixed] - Job Title and Title fields now hidden for company-type partners (shown only for individuals)
* #1231 [fixed] - Fixed broken Facebook social link URL in Website plugin
* #1229 [fixed] - Archived records appearing in the "All" tab for Manufacturing Operations, Work Centers, and Bills of Materials
* #1225 [fixed] - Fixed inventory operation cancellation on sales orders
* #1220 [fixed] - Linked purchase order receipts to their order operations
* #1219 [fixed] - Navigation group labels now update correctly on locale switch
* #1216 [fixed] - Removed duplicate Auth import in LeaveAccrualLevel model
* #1442 [fixed] - Fixed missing pt_BR translations for field and operation resources
* #1441 [fixed] - Fixed bill of materials resource issue
* #1393 [fixed] - Fixed manufacturing plugin uninstall cleanup and reinstall consistency
* #1387 [fixed] - Fixed Arabic RTL PDF rendering issues (DomPDF + DejaVu font, weight/currency handling)
* #1296 [fixed] - Fixed manufacturing order consumption check for soft-deleted products and UOMs
* #1440 [fixed] - Fixed missing translations across the app
* #1437 [fixed] - Fixed a translation issue
* #1435 [fixed] - Issue #839 resolved
* #1434 [fixed] - Fixed chatter message issues
* #1426 [fixed] - Fixed chained inventory operations issue
* #1424 [fixed] - Fixed duplicate notification issue
* #1421 [fixed] - Fixed work order's custom operation name issue
* #1417 [fixed] - Fixed "Destination to Scrap Location" Playwright test
* #1413 [fixed] - Fixed product table reorder saving in inverted order
* #1412 [fixed] - Fixed create-button grouping issue
* #1410 [fixed] - Corrected scrap view label to "Scrap Location"
* #1408 [fixed] - Re-fixed issue #1397
* #1407 [fixed] - Fixed refund redirect to 404 page
* #1403 [fixed] - Fixed miscellaneous issues
* #1402 [fixed] - Purged orphaned chatter records on plugin uninstall
* #1401 [fixed] - Issue #1400 resolved
* #1395 [fixed] - Fixed a location issue
* #1394 [fixed] - Fixed a backorder issue
* #1391 [fixed] - Issue #1348 resolved
* #1390 [fixed] - Issue #1353 resolved
* #1389 [fixed] - Issue #1329 resolved
* #1384 [fixed] - Issue #1330 resolved
* #1383 [fixed] - Fixed broken blog image resizing issue
* #1382 [fixed] - [Security] Prevented unauthorized viewing/editing of chatter messages (IDOR)
* #1378 [fixed] - Fixed chatter issues
* #1376 [fixed] - Issue #1374 resolved
* #1375 [fixed] - Issue #1373 resolved
* #1366 [fixed] - Fixed a receipt issue
* #1365 [fixed] - Fixed an issue
* #1362 [fixed] - Issue #1353 resolved
* #1361 [fixed] - Issue #1326 resolved
* #1360 [fixed] - Issue #1333 resolved
* #1359 [fixed] - Issue #1335 resolved
* #1358 [fixed] - Issue #1347 resolved
* #1356 [fixed] - Issue #1350 resolved
* #1355 [fixed] - Issues #1348 and #1346 resolved
* #1344 [fixed] - Fixed an operation update issue
* #1342 [fixed] - Fixed a chatter UI issue
* #1340 [fixed] - Hid "Pick from" field when inventory is not tracked
* #1337 [fixed] - Fixed package selection issues in quantity creation
* #1324 [fixed] - Fixed an issue
* #1323 [fixed] - Fixed a customer authentication issue
* #1321 [fixed] - Fixed chatter issues
* #1320 [fixed] - Fixed location validation issues
* #1319 [fixed] - Issue #1235 resolved
* #1314 [fixed] - Issue #1233 resolved
* #1311 [fixed] - Issue #1236 resolved
* #1300 [fixed] - Issue #1230 resolved
* #1299 [fixed] - Fixed a package issue
* #1298 [fixed] - Fixed a package location issue
* #1297 [fixed] - Fixed an invoice policy issue
* #1295 [fixed] - Issue #1294 resolved
* #1291 [fixed] - Fixed chatter issues
* #1290 [fixed] - Fixed quotation messaging issues
* #1288 [fixed] - Fixed inventory warning issue when changing warehouse
* #1283 [fixed] - Fixed purchase order issues
* #1282 [fixed] - Fixed an issue
* #1281 [fixed] - Fixed validation issues
* #1280 [fixed] - Fixed sale order issues
* #1279 [fixed] - Fixed non-tracking product issues
* #1276 [fixed] - Fixed nested resource issues
* #1268 [fixed] - Fixed an inventory rule issue
* #1266 [fixed] - Fixed issues
* #1265 [fixed] - Fixed dropship print issue
* #1263 [fixed] - Validated BOM component product
* #1261 [fixed] - Fixed issues
* #1260 [fixed] - Fixed backorder settings issue
* #1259 [fixed] - Fixed issues
* #1258 [fixed] - Fixed backorder issues
* #1257 [fixed] - Fixed a backorder issue
* #1256 [fixed] - Fixed issues
* #1255 [fixed] - Fixed sale order warehouse selection
* #1252 [fixed] - Fixed inventory document creation issue when confirming sale order
* #1186 [fixed] - Issue #1170 resolved

# 🚀 CHANGELOG — v1.4.0

### 🧩 Features

* Added Manufacturing module with Bill of Materials (BOM), Manufacturing Orders, Work Orders, Work Centers, and Operations sub-navigation
* Added Sharding and Reporting support 
* #1175 Multi-language support with user preferences and session-based locale switching
* #1160 Calendar management functionality refinements
* #1198 Enhanced Package Type form with new fields for barcode, dimensions, and weight
* #1178 Added parent-child relationship support for accounts
* #1179 Added grouping for Chart of Accounts
* #1194 Enhanced Activity Plans integration across multiple resources
* Added support for Partial Return in inventory operations

### ✨ Improvements

* #1203 Upgraded framework and dependencies to Laravel 13
* #1155 Added Playwright tests for Purchases plugin
* #1150 Added translations consistency check command and CI workflow
* #1149 Removed unused Arabic translation setup script
* #1159 Refactored column manager component for improved readability and maintainability
* #1164 Enhanced location model to update full name and parent path on creation and saving
* #1200 Simplified top bar item button styling
* #1176 Refactored message pinning logic and updated SVG icons in chatter
* #1195 Updated chatter panel styles for improved header visibility in dark mode
* #1177 Updated activity types URL and adjusted resource slug and cluster
* #1174 Removed duplicate/unused Auth facade imports
* Removed `phpunit` from `composer.json` (now managed via Laravel dev requirements)
* Applied settings-driven values in place of hardcoded ones
* Refactored `freeReservation` to use `update` instead of `decrement` for quantity adjustment

### 🐛 Fixes

* #1167 [fixed] - Issue #1167 resolved
* #1188 [fixed] - Issue #1188 resolved
* #1191 [fixed] - Issue #1191 resolved
* #1192 [fixed] - Issue #1192 resolved
* [fixed] - Sub-location issue in inventory
* [fixed] - Sale order to inventory operation linking issue
* [fixed] - Quantity availability and print package issues

# 🚀 CHANGELOG — v1.3.1

### ✨ Improvements

* Refactor RTL support and add traits for Filament defaults and router macros and refactor providers.

### 🐛 Fixes

* [fixed] - Update temporary file upload configuration to set default disk and add authentication middleware
* [fixed] - Fixed table views issue

# 🚀 CHANGELOG — v1.3.0

### 🧩 Features

* Added REST API support  
* Generated API documentation  

### ✨ Improvements

* Upgraded to Filament v5
* Enhanced CompanyResource actions visibility and added archived tab handling in ListCompanies
* Added Playwright tests for Companies and Users
* Integrated Filament Shield configuration for plugins
* Introduced User Active and Inactive status
* Optimized roles management
* Added full Arabic translation support

### 🐛 Fixes

* [fixed] - Resolved compatibility issues.
* [fixed] - Fixed UI issues in the repeater select box.
* [fixed] - Fixed top bar dropdown menu for small screen devices.
* [fixed] - Resolved refund navigation issue.
* [fixed] - Prevented logged-in users from deleting themselves and made roles a required field.
* [fixed] - Improved role creation and update notifications and enhanced role management logic.
* [fixed] - Fixed failing tests.
* [fixed] - Resolved getUrl compatibility issue.
* [fixed] - Fixed unique validation during updates for company and branch names.
* [fixed] - Added support for multiple UOM (Units of Measure).
* [fixed] - Added migration to update unit of measure factor precision and recalculate factors.
* [fixed] - Added show/hide (eye icon) toggle for password field.
* [fixed] - Fixed global search issue.
* [fixed] - Resolved error in the project dashboard.

* #1025 [fixed] - Purchase Agreement visible for all vendors in RFQ creation
* #1037 [fixed] - Receipt Not Generated for Updated Quantity in Purchase Order
* #1038 [fixed] - Edit Receipt Opens View Receipt Page
* #1039 [fixed] - Unable to Add Product After Confirming Empty Purchase Order
* #1040 [fixed] - Exception Error 500 When Deleting Product Line After RFQ Confirmation
* #1043 [fixed] - Blanket Order Functionality Not Working as Expected
* #1045 [fixed] - Purchase Order Approval Minimum Amount Not Triggering Approval Flow
* #1051 [fixed] - Register Payment Wizard Error After Paying Invoice
* #1053 [fixed] - 500 Server Error When Adding Bank Account to Journal 
* #1055 [fixed] - Inactive Currencies Visible in Company/Branch Creation
* #1057 [fixed] - Logged-in User Can Cause Deadlock When Changing Own Resource Permissions
* #1058 [fixed] - Email Validation Conflict Between Contacts and Users
* #1072 [fixed] - 500 Error When Force Deleting Used Company from Archived Tab
* #1077 [fixed] - System Allows Creating Multiple Companies with Same Name (Name Should Be Unique)
* #1079 [fixed] - Validation error when editing product attribute and adding new value
* #1085 [fixed] - filament build artifacts neither gitignored nor committed 
* #1086 [fixed] - Security: Missing Authorization on Multiple REST API Controllers 
* #1094 [fixed] - Partner Not Saved in Journal Entry After Creation 
* #1099 [fixed] - Bug: Invoice and Bill Datagrid Showing Incorrect Data 
* #1101 [fixed] - Bug: Prevent Force Deleting a Product That Is Already in Use 
* #1105 [fixed] - Bug: Quotation Attachment Not Visible in Email or Chatter 
* #1110 [fixed] - Bug: Exception when removing product lines from RFQ with selected Purchase Agreement 
* #1111 [fixed] - Bug: Deliveries not updating after quantity change in confirmed Sales Order 
* #1114 [fixed] - Installation Failed Plugins 
* #1116 [fixed] - Bug: Error when adding columns from Column Manager in Deliveries 
* #1118 [fixed] - Bug: 500 Server Error When Sorting Roles Column in User List 
* #1122 [fixed] - Bug: Product dropdown in repeaters shows variants of archived parent products  
* #1123 [fixed] - Bug: Unit price updates incorrectly when changing quantity in RFQ created from Purchase Agreement  
* #1130 [fixed] - Variant cost not updated when regenerating variants after product cost change 
* #1131 [fixed] - Bug: Manage Stock Move Lines Vanish When Adding Multiple Entries 

# 🚀 CHANGELOG — v1.3.0-BETA3

### 🧩 Features

* Added Two-Factor Authentication

### ✨ Improvements

* Upgraded to Filament v4.5
* Added expand/collapse feature in accounting reporting
* Now pages and widgets in roles are plugins based
* Remove unnecessary actions from record pages
* Pages and widgets under role form now will be appearing in plugin section
* Reset active table view to default after deleting a table view
* Updated color representation for SENT state in OrderState enums

### 🐛 Fixes

* [fixed] - Permission issues fixed
* [fixed] - Fixed partner ranking issue if ranking column has null value
* [fixed] - Pay invoice/bill issue fixed
* [fixed] - Fixed global search issues
* [fixed] - Fix query to use tableView ID instead of view_key for fetching favorites
* [fixed] - Fixed print Picking Operation slip issue in inventory plugin
* [fixed] - Fix the GUI installation plugins with php binary
* [fixed] - Fix the chatter causer profile and user related issue
* [fixed] - Fix the purhcase order pdf download forbidden issue
* [fixed] - Fix the config serialization issue
* [fixed] - Fixed vendor price list issue when updating the qty
* [fixed] - Fix missing translation of incoterm
* [fixed] - Fix the issue of reference name not showing proper refernce number
* [fixed] - Fixed credit/refund reset to draft issue
* [fixed] - Fix the name on null while creating the journal.

* #554 [fixed] - Resource Permission Scope (Individual, Group, Global) Not Working as Expected
* #889 [fixed] - Currency Management Resource
* #964 [fixed] - Purchases Plugin: RFQ Print Missing Info & No PO Print Action
* #1001 [fixed] - 500 Internal Server Error When Creating Journal from Create Invoice (Sale Type)
* #1002 [fixed] - Journal Shows ID Instead of Name When Created from Invoice (Purchase Type)
* #1026 [fixed] - Unable to view or download RFQ – 403 Error from Chatter

# 🚀 CHANGELOG — v1.3.0-BETA2

### 🧩 Features

* Export feature added to the invoice/accounting tables

### ✨ Improvements

* Added progress stepper for infolist
* Remove unused dependencies from composer.json and composer.lock
* Refactor log attribute labels for move, payment, order, and requisition models to improve consistency and clarity
* Optimized: accounting reporting optimized by lazy move lines loading
* Added prices in RFQ template

### 🐛 Fixes

* [fixed] - Fixed customer login page issue
* [fixed] - Fixed global search issues
* #966 [fixed] - Accounting Plugin: Feature Request: Print Vendor Bill
* #965 [fixed] - Invoices Plugin: Vendor Bill Purchase Tax Not Saved
* #964 [fixed] - Purchases Plugin: RFQ Print Missing Info & No PO Print Action
* #963 [fixed] - Support Plugin: CurrencyRate - Conflicting Date Field & Design Issue
* #962 [fixed] - Employee Plugin: EmployeeSkill - Duplicate and Missing User Relationships Use
* #961 [fixed] - Employees Plugin: SkillLevelRelationManager - Color Logic Gap
* #960 [fixed] - Employees Plugin: SkillTypeResource - Color Select CSS Variable Not Rendering
* #959 [fixed] - Employees Plugin: CalendarResource - Incorrect date() Formatting on Numeric Fields
* #957 [fixed] - Employees Plugin: EmployeeCategory - Undefined fake() Function
* #936 [fixed] - Cannot create quotations and invoices for resgistered Customer or created Contact
* #889 [fixed] - Currency Management Resource


# 🚀 CHANGELOG — v1.3.0-BETA1

### 🧩 Features
* Accounting plugin has been added

### ✨ Improvements

* Plugin system refactored to support multi-vendor architecture - removed hardcoded vendor paths and implemented dynamic plugin discovery using PHP reflection.
* Enhanced plugin manager to automatically detect plugin directories regardless of vendor name, improving extensibility.
* Improved plugin uninstallation - fixed migration rollback process and ensured proper cleanup of plugin data.
* Fixed file path resolution issues in plugin operations for both web and CLI contexts.
* Added robust third-party plugin filtering to prevent errors from non-PackageServiceProvider plugins.
* Improved plugin icon display with proper fallback handling for custom and default icons.
* Chatter functionality refactored with improved ownership tracking and fixed redundant logs.
* Enhanced permission system and access control across multiple resources.
* Added validation for scrap resource quantity (minimum of 1 required).
* Improved inventory tracking validation and notifications in product editing.
* Added payments functionality to invoices and bills.
* Refactored bank account management and enhanced payment methods display.
* Updated dashboard to be dynamic and core-plugin-driven.
* Improved global search functionality.

### 🐛 Fixes

* #930 [fixed] - Internal Server Error when customer views their order.
* #923 [fixed] - Error while adding customer bank account: Unknown column `partners_bank_accounts.customer_id`.
* #918 [fixed] - Sales Plugin: Quotation/Sales Order - Total Not Updated When Line Items Deleted.
* #917 [fixed] - Sales Plugin: Quotation/Sales Order - Margin Data Not Persisted After Saving.
* #916 [fixed] - Missing Archive/Unarchive Bulk Actions in Configuration Resources.
* #915 [fixed] - Inventories Plugin: Scrap - Allows Zero Quantity Operations.
* #914 [fixed] - Inventories Plugin: Non-Storable Products - Stock Movements Not Prevented.
* #894 [fixed] - Accounting Plugin: Journal Resource: Inbound & Outbound Payment Method Schema Order Mismatch.
* #893 [fixed] - Invoices & Accounting Plugin: Null Date On Invoice Creation: Move::class.
* #892 [fixed] - Sales Plugin: Cannot Delete Order Line & Table Display Issues.
* #891 [fixed] - Accounting Plugin: Cannot Create Tax - Invalid Enum Access.
* #890 [fixed] - Product Plugin: Cannot Print Labels For Product Variants.
* #888 [fixed] - Missing Inventory Section In Sales & Invoices Plugin Product Edit/Create.
* #886 [fixed] - Invoices Plugin: Division By Zero On Payment Confirmation.
* #882 [fixed] - Invoices Plugin: Hardcoded Currency Dropdown In Invoice Creation.
* #881 [fixed] - Sales Plugin: Null Journal On Invoice Creation Action.
* #880 [fixed] - Sales Plugin: Missing Inventory Table On Sales Operations.
* #879 [fixed] - Fresh installation not successful: CustomerResource Class Not Found.
* #878 [fixed] - Type mismatch error in `TaxesSettings` class when attempting to assign a `TaxIncludeOverride` enum.
* #868 [fixed] - Vendor Bill incorrectly uses Customer Invoice email template (Vendor shown as Customer).
* #854 [fixed] - Customer ID displayed when editing an invoice linked to a soft-deleted customer.
* #850 [fixed] - Prefilled data not loading automatically in form fields.
* #848 [fixed] - Exception error when applying country filter on Company data grid.
* #834 [fixed] - Getting server error when adding a rule in the filter of any data grid.
* #833 [fixed] - Force deleting a single applicant deletes the entire data grid.
* #832 [fixed] - "Favourite" label missing from column reordering settings.
* #831 [fixed] - Translation appearing on the recruitment dashboard graph.
* #827 [fixed] - Role permission automatically removed after creating a user from employee creation.
* #824 [fixed] - Plugins hide quickly when browse by phone screen.
* #823 [fixed] - Plugins not visible in the admin panel when APP_DEBUG=false.
* #821 [fixed] - Internal server error when creating a quotation with optional products.
* #818 [fixed] - Company dropdown in customer creation form shows all users, customers, employees, and companies.
* #811 [fixed] - Sales invoices, credit notes, and payments.
* #698 [fixed] - Make Dashboard Dynamic & Core-Plugin-Driven.
* #541 [fixed] - Parent Products Should Not Be Displayed in Product Dropdown.
* #536 [fixed] - Accounts plugin menu.
* #520 [fixed] - Access Control Failure: Users Can View Restricted Sections Without Proper Permissions.
* #510 [fixed] - Image Name and Size Displayed on Frontend in Website Content Page.
* #458 [fixed] - Preceding Subtotal Field Accepts Invalid String Input in Tax Group Creation.
* #454 [fixed] - First word must be capital.
* #247 [fixed] - After the Fresh Installation of Aureus ERP, we can see the Dashboard is appearing. It should open up with Roles Section.
* #171 [fixed] - Quantity Delivered and Quantity Invoiced Should Be Non-Editable After Quotation Confirmation.
* Fixed plugin discovery to show both installed and uninstalled plugins correctly.
* Fixed undefined variable error in plugin migration rollback process.
* Fixed absolute vs relative path issues in file_exists() checks for plugin operations.
* Fixed chatter scroll issues.
* Fixed reverse redirect issues.
* Fixed settings loading issues.
* Fixed migration handling in install/uninstall commands.
* Fixed global search issues.
* Fixed typo errors.
* Removed unused dependencies and policy classes.


# 🚀 CHANGELOG — v1.2.0

### Upgrade

* Upgraded to **Filament v4.1** — added support for the new Compact Repeater layout, improved Column Manager synchronization in repeatable entries, and refined overall UI consistency for a smoother user experience.

### 🧩 Features
* #858 [fixed] - Plugin Manager with GUI Install/Uninstall.


### 🐛 Fixes

* #805 [fixed] - fix Bank model filename.
* #806 [fixed] - issue_template_fixed.
* #808 [fixed] - Fixed Route [login] not defined error.
* #541 [fixed] - Parent Products Should Not Be Displayed in Product Dropdown.
* #826 [fixed] - fix employee updation when related user already selected.
* #817 [fixed] - Conflicting notifications.
* #818 [fixed] - Company dropdown in customer creation form shows all users, customers, employees, and companies.
* #831 [fixed] - Translation appearing on the recruitment dashboard graph.

* #821 [fixed] - Internal server error when creating a quotation with optional products.
* #833 [fixed] - Force deleting a single applicant deletes the entire data grid.
* #834 [fixed] - Getting server error when adding a rule in the filter of any data grid.
* #832 [fixed] - “Favourite” label missing from column reordering settings.
* #824 [fixed] - Plugins hide quickly when browse by phone screen.
* #827 [fixed] - Role permission automatically removed after creating a user from employee creation.
* #848 [fixed] - Exception error when applying country filter on Company data grid.
* #850 [fixed] - Prefilled data not loading automatically in form fields.
* #854 [fixed] - Customer ID displayed when editing an invoice linked to a soft-deleted customer.


### ✨ Improvements
* #804 [fixed] - improved navigations.
* #809 [fixed] - Refactor email notification handling for PO/RFQ with detailed status messages.
* #857 [fixed] - update the ui of the chatter.
* #856 [fixed] - fixed namespace issue in ci/cd.
* #853 [fixed] - filament version upgrade 4.1.
* #835 [fixed] - Add “Open Product” action in product repeater items.
* #828 [fixed] - Update APP_NAME from AureusERP to YourERP.
* #822 [fixed] - Reorderable Columns.
* #812 [fixed] - fixed unique name issue.
* #813 [fixed] - Improve Page Navigation Layout for Clustered and Record Views.
* #816 [fixed] - refactor codebase.




# 🚀 CHANGELOG — v1.1.0

### 🐛 Fixes

* #748 [fixed] - Internal server error when opening the dashboard calendar in Time-off plugin.
* #754 [fixed] - Fixed installation issue.
* #755 [fixed] - Exception error after changing admin password – "Route [login] not defined.
* #756 [fixed] - Added Missing Translation.
* #757 [fixed] - Form table repeater.
* #759 [fixed] - remove redundant theme imports from plugins to reduce CSS size.
* #762 [fixed] - Updated Readme.md.
* #763 [fixed] - enhance ERP installation command with admin user options.
* #764 [fixed] - updated permissions for various resources in filament-shield.
* #767 [fixed] - time-off bug fix.
* #770 [fixed] - Optimized role performance issue.
* #771 [fixed] - Refactor TableView plugin.
* #772 [fixed] - Refactored IconPicker.
* #774 [fixed] - Database not wiped during reinstallation, causing duplicate UOM (Unit of Measure) entries.
* #777 [fixed] - Terminal error during composer install due to missing SQLite database file.
* #780 [fixed] - Access Control Failure: Users Can View Restricted Sections Without Proper Permissions.
* #781 [fixed] - Update accept invitation translations.
* #783 [fixed] - Added 'buy' action placeholder text in RuleResource.
* #784 [fixed] - Fixed dashboard issue.
* #785 [fixed] - fix double notification on Quotation mailing.
* #786 [fixed] - remove the unused imports.
* #787 [fixed] - fix label translation key.
* #789 [fixed] - Navigation refactor.
* #790 [fixed] - sale Invoice Creation Issue.
* #794 [fixed] - made dashboard form responsive.
* #795 [fixed] - Fixed logout issue.
* #796 [fixed] - Fixed website login route issue.
* #797 [fixed] - Removed double section from project dashboard.
* #798 [fixed] - Emploment Type Create Modal, Translation need to be updated. #121
* #799 [fixed] - Fix form submission in CancelQuotationAction to enable email sending.
* #800 [fixed] - Refactor purchase order form.
* #801 [fixed] - Added missing navigation icon in DepartmentResource .
* #802 [fixed] - In Tags, View the tag there color should appear instead of icon. #152




# 🚀 CHANGELOG — v1.0.0

### Upgrade

* Upgraded to **Filament v4** for improved performance, UI enhancements, and compatibility.

### 🐛 Fixes

* #745 [fixed] - Product dropdown in packaging shows all products instead of only tangible goods.
* #742 [fixed] - Internal server error when force deleting a leave type that is already in use.
* #738 [fixed] - Company ID displayed when editing quotation linked to a deleted company #738
* #737 [fixed] - Company ID displayed when editing department linked to a deleted company #737
* #736 [fixed] - Company field shows ID when linked company is soft deleted in purchase agreement #736
* #735 [fixed] - Company data grid missing archived option and lacking validation for force delete #735
* #733 [fixed] - Internal server error when sending sales order by email after confirmation #733
* #732 [fixed] - Company ID is displayed when editing an invoice linked to a deleted company #732
* #724 [fixed] - Bug: Timesheet table displays wrong minutes #724
* #708 [fixed] - Internal Server Error When Clicking "Reorder Records" Button on Companies Data Grid Page #708
* #704 [fixed] - Internal Server Error When Forcing Deletion of a User Assigned to an Employee #704
* #696 [fixed] - Internal Server Error When Creating Role Without Guard Name #696
* #695 [fixed] - Changing Guard Name of Role Assigned to Admin User Causes System Lockout #695
* #693 [fixed] - System Fails to Assign Permissions Using "Select All" for Roles With More Than 6 Plugins #693
* #690 [fixed] - System Allows Multiple Employees to Be Assigned to the Same User #690
* #689 [fixed] - "Create Invoice" Button Not Visible After Confirming Sales Quotation in Sales Order Page #689
* #688 [fixed] - Internal Server Error on Project Dashboard When Clicking Projects Dropdown #688
* #687 [fixed] - Internal Server Error on Time-Off Dashboard When Leave Type Is Created Without Color #687
* #686 [fixed] - Internal Server Error on Project Dashboard When Changing Data Limit to "All" in Top Assignees and Top Projects #686
* #683 [fixed] - Admin User Should Not Be Deletable to Prevent System Lockout #683
* #678 [fixed] - Default Admin role can be deleted, causing permanent system lockout #678
* #677 [fixed] - Default Admin role allows removal of critical permissions from itself, leading to lockout #677
* #675 [fixed] - System Allows "Request Date From" to Be Greater Than "Request Date To" Without Validation in Time-Off Creation #675
* #672 [fixed] - Job Description and Job Requirements Display Data Inside <p> Tags #672
* #665 [fixed] - Quotation Currency Not Updating Automatically Based on Selected Company #665
* #664 [fixed] - Bill Currency Not Updating Automatically Based on Selected Company #664
* #663 [fixed] - Company ID Displayed Instead of Name When Editing Routes Linked to a Deleted Company #663
* #662 [fixed] - Check Availability Button Not Working on Delivery Page After Clicking "Mark as To Do #662
* #661 [fixed] - Parent Department ID Displayed When Editing Child Department After Parent Deletion #661
* #660 [fixed] - Internal Server Error When Adding Long External Notes While Creating Inventory Location #660
* #659 [fixed] - Internal Server Error When Adding Long Description in Employee Time-Off #659
* #657 [fixed] - No Success Message Displayed When Creating Time Off #657
* #618 [fixed] - Filament Path Shown Instead of Success Message When Deleting Candidates #618
* #615 [fixed] - Soft Deleted Applicants Still Visible in Data Grid Despite Success Message #615
* #612 [fixed] - Internal Server Error When Adding Skills to an Applicant in Recruitment Plugin #612
* #608 [fixed] - Internal Server Error When Adding Long Note While Creating Payment Terms #608
* #605 [fixed] - Missing Route Validation on Sales Order Confirmation After Editing the Order #605
* #649 [fixed] - Unnamed Checkboxes Displayed in Roles Widget Section #649
* #642 [fixed] - Internal Server Error When Clicking "Set as Checked" After Confirming Credit Note in Bill Creation #642
* #623 [fixed] - Extension Tab Overflows Screen on Applicants Page #623
* #622 [fixed] - Internal Server Error When Deleting Employee Used in Time Off Records #622
* #620 [fixed] - Edit Button on Delivery Opens View Page Instead of Edit Page #620
* #603 [fixed] - RFQ Label Missing in Purchase Plugin – Displays Only "Quotation" Instead of "RFQ" #603
* #602 [fixed] - No Success Message Displayed After Deleting Tax Group #602
* #600 [fixed] - Internal Server Error When Adding Long Description While Creating Tax #600
* #559 [fixed] - Sales Orders jump to Sales Orders State after Click confirm #559
* #550 [fixed] - Company ID Displayed Instead of Name After Deleting Company in Product Creation #550
* #549 [fixed] - Favorites Icon Not Visible on Product Page but Still Functioning on Click #549
* #547 [fixed] - Internal Server Error When Editing Partner Linked to Deleted Company #547
* #546 [fixed] - Account Holder Name Selection Not Working Correctly While Creating Bank Account
* #545 [fixed] - "Configuration" Breadcrumb Disappears After Managing Due Terms in Payment Terms Module
* #544 [fixed] - Translation Keys Displayed Instead of Labels in Payment Terms Sorting Dropdown
* #543 [fixed] - Incorrect Labeling on Vendor Payments Page Showing Customer Fields Instead of Vendor
* #542 [fixed] - Login and Register Buttons Missing on Mobile View After Installing Website Plugin
* #540 [fixed] - Created Customer Not Visible in Vendor Dropdown During Bill Creation
* #539 [fixed] - Product Icon Not Displayed in Invoicing Customer Products
* #538 [fixed] - Incorrect Breadcrumb Hierarchy on Vendor Creation Page
* #533 [fixed] - Server Error (500) When Trying to Add a Product to a Purchase Quotation
* #519 [fixed] - Internal Server Error When Returning a Dropship Transfer
* #515 [fixed] - Internal Server Error When Adding Products in Invoices Due to Missing Currency Value
* #514 [fixed] - Unable to Recreate Category with Same Name After Deletion Due to Slug Conflict
* #513 [fixed] - Internal Server Error on Blog Page After Deleting Associated Category
* #512 [fixed] - Category ID Displayed Instead of Name After Deleting Used Blog Category
* #511 [fixed] - Unpublished Pages Are Visible on Frontend Despite Not Clicking Publish
* #509 [fixed] - Activity Types Count Displays Zero Despite Existing Records
* #508 [fixed] - Terminal Error on Running `php artisan db:seed` After Installing Invoice Plugin
* #507 [fixed] - Internal Server Error When Re-running `php artisan erp:install` and Attempting Login
* #505 [fixed] - Incorrect Button Label on Public Holidays Page
* #504 [fixed] - No Validation for Start Date Being Later Than End Date in Public Holiday Creation
* #503 [fixed] - Internal Server Error When Creating Accrual Plan with Carry Over Date Set to Day 31
* #502 [fixed] - Internal Server Error When Searching on Accrual Plans
* #501 [fixed] - Incorrect Leave Count When Selecting Time Off Dates from Calendar
* #500 [fixed] - Internal Server Error When Selecting "Created By" Filter in Job Positions
* #499 [fixed] - Internal Server Error When Editing Activity Plan After Deleting Associated Company
* #498 [fixed] - Department ID Visible Instead of Name After Department Deletion in Employee Creation
* #497 [fixed] - Internal Server Error When Searching on Skills Page in Employees Plugin
* #496 [fixed] - Internal Server Error When Selecting 'Group By Type' Filter on Manage Resume Page
* #495 [fixed] - Internal Server Error Occurs Instead of Validation Message When Deleting Used Project Stage
* #494 [fixed] - Project ID Visible in Task Stages After Deleting the Associated Project
* #493 [fixed] - Internal Server Error When Deleting a Task Stage That Is in Use
* #492 [fixed] - Internal Server Error When Creating a Task Due to Incorrect Data Type in `json_decode`
* #491 [fixed] - Internal Server Error When Entering Non-Numeric Text in "Allocated Hours" Field During Project Creation
* #489 [fixed] - Purchase Agreement Allows End Date Earlier Than Start Date Without Validation
* #488 [fixed] - Vendor ID Displayed Instead of Name After Deleting Used Vendor in Purchase Agreement
* #485 [fixed] - Internal Server Error When Adding Product in Quotation Creation in Purchase Plugin
* #480 [fixed] - Lineitem Display UX Issue (Purchase/Order/Etc) - Design/Layout Fix
* #479 [fixed] - Package ID Displayed Instead of Package Name When Selecting Non-Internal Location During Quantity Creation
* #478 [fixed] - Internal Server Error When Searching in Scrap Moves Search Bar
* #475 [fixed] - Internal Server Error When Selecting "Scheduled At" From Filter Dropdown on Receipt Page
* #474 [fixed] - Internal Server Error When Editing Receipt With Deleted Product
* #473 [fixed] - Contact ID Displayed Instead of Name After Deleting Contact in Receipt
* #467 [fixed] - \[Clean Code] Removed Duplication from Task Model in Project Plugin
* #466 [fixed] - Task Creation Error: `json_decode(): Argument #1 ($json) must be of type string, Webkul\Project\Enums\TaskState given`
* #464 [fixed] - Internal Server Error When Editing Quotation After Deleting Associated Product
* #463 [fixed] - Internal Server Error When Deleting Order Lines After Sales Order Confirmation
* #462 [fixed] - Customer ID Visible After Customer Deletion During Quotation Creation
* #461 [fixed] - Internal Server Error When Creating Refund with Payment Term Using 'Days After End of Next Month' Delay Type
* #460 [fixed] - Exception Thrown When Clicking "Created By" Column in Resume Datagrid
* #457 [fixed] - Tax Configuration Details Not Appearing on View Page After Save
* #456 [fixed] - Exception Thrown When Editing and Saving Reporting by Employee
* #455 [fixed] - Requested Date From, Requested Date To, and Requested Days/Hours not showing in Reporting by Employee
* #444 [fixed] - Internal Server Error When Entering String in Lead Time Field While Creating Quotation
* #443 [fixed] - Product ID Displayed in Edit Quotation After Deleting Associated Product
* #437 [fixed] - Product ID Displayed Instead of Name in Packagings After Deleting the Associated Product
* #432 [fixed] - Internal Server Error When Creating Activity Type with Out-of-Range Delay Count
* #431 [fixed] - Internal Server Error When Selecting Associated Model in Activity Types Filter
* #422 [fixed] - Internal Server Error When Saving Changes in Sales Orders
* #420 [fixed] - No Validation Triggered for Negative Packaging Quantity in Quotation
* #418 [fixed] - Internal Server Error When Searching in Quotations
* #416 [fixed] - Internal Server Error When Deleting Tax Group Used in Taxes
* #415 [fixed] - Internal Server Error When Deleting Taxes Used in Invoices or Credit Notes
* #414 [fixed] - Translation Keys Displayed Instead of Success Message When Creating Payment Due Term
* #413 [fixed] - Payment Term ID Displayed Instead of Payment Term (Deleted) After Deletion in Invoice
* #412 [fixed] - Recipient Bank ID Displayed Instead of Label After Bank Account Deletion in Vendor Bills
* #411 [fixed] - Customer Bank Account ID Displayed Instead of Account Number When Deleted in Invoices Section
* #410 [fixed] - Internal Server Error When Searching on Payments Page in Invoices Under Customers Section
* #409 [fixed] - Internal Server Error When Exceeding 350 Characters Limit in Credit Note (Reason displayed on Credit Note) on View Invoice
* #408 [fixed] - Payment Method Dropdown Displays Blank When Attempting to Pay Invoice
* #405 [fixed] - Tooltip Displays File Path Instead of Meaningful Suggestion
* #404 [fixed] - Toggle buttons for "Is Visible Header Menu" and "Is Visible Footer Menu" are not working independently
* #403 [fixed] - Old Attribute Values Still Visible After Changing Product Attribute
* #402 [fixed] - Internal Server Error When Creating Storage Categories Under Inventory Configuration
* #400 [fixed] - wrong link: in settings manage logistic goes to contacts
* #399 [fixed] - Internal Server Error When Deleting a Variant Option from an Existing Attribute
* #395 [fixed] - Description Content Wrapped in <p> Tags on View Lots Page After Lot Creation
* #390 [fixed] - Internal Server Error When Searching on Manage Operation Page in Product Packages
* #387 [fixed] - Product ID Visible Instead of Name After Product Deletion in Storage Categories (Capacity by Products)
* #386 [fixed] - Exception error when creating a new My Time Offs
* #385 [fixed] - Exception error when creating a new Time Off Allocation
* #384 [fixed] - Exception error when creating "By Employees" Reporting with document upload
* #379 [fixed] - Source and Destination Location IDs Shown Instead of Location Names After Deleting Locations in Operation Type
* #378 [fixed] - Leave Accrual Levels not visible after saving a new Accrual Plan
* #377 [fixed] - Inappropriate translation appearing in the Color section when creating a new Leave Type
* #375 [fixed] - Internal Server Error When Editing Attribute and Deleting Variant Option inside the Product
* #370 [fixed] - Internal Server Error When Creating Receipt with a Deleted Operation Type
* #361 [fixed] - Internal Server Error When Editing Product After Deleting Assigned Attribute from Configuration
* #356 [fixed] - Internal Server Error Occurs When Editing Receipt with Deleted Operation Type
* #355 [fixed] - Internal Server Error Occurs When Editing Receipt With Deleted Location
* #354 [fixed] - Incorrect or inappropriate translation in warning message when creating Activity Plan for Sales
* #353 [fixed] - Disabled Fields Become Editable After Saving Stock Moves on Validated Receipt
* #352 [fixed] - Internal Server Error When Selecting Destination Location with Non-Internal Location Type
* #350 [fixed] - Internal Server Error When Searching with a Single alphabet in Mega Search
* #349 [fixed] - Tooltip Displays File Path Instead of Proper Suggestion
* #348 [fixed] - Internal Server Error When Creating Receipt with "Internal Transfers" After Deleting All Locations
* #347 [fixed] - Source and Destination Location IDs Shown Instead of Location Names After Deletion in Internal Transfers
* #346 [fixed] - Warehouse ID Displayed Instead of Warehouse Name in Operation Types After Deletion
* #345 [fixed] - Internal Server Error When Creating Duplicate Product Quantity Instead of Validation Error
* #340 [fixed] - Exception error appears when adding a skill while editing a candidate
* #329 [fixed] - "Date From" and "Date To" missing on view page after creating Job Position
* #328 [fixed] - Selected company in Activity Plan is not saved correctly — defaults to another company
* #326 [fixed] - Unable to Create Quotation for Products with Cost Price Greater Than Sales Price
* #325 [fixed] - Terminal Error on Running php artisan migrate:fresh When Sales Orders Exist
* #324 [fixed] - Internal Server Error When Selecting Currency in Filter Dropdown
* #320 [fixed] - Negative Price Value Allowed During Product Creation
* #317 [fixed] - Internal Server Error When Creating a Warehouse
* #316 [fixed] - Company Logo heading is missing when logo and color are not added during company creation
* #315 [fixed] - Description and Deadline Fields Become Blank After Creating a Receipt
* #314 [fixed] - Internal Server Error When Searching on Manage Variants Page
* #313 [fixed] - Product ID Displayed After Deleting Product That Is in Use
* #312 [fixed] - Internal Server Error on Applying Adjustment After Entering Counted Quantity
* #310 [fixed] - Internal Server Error When Entering String in Counted Quantity Field in Adjustment Section
* #309 [fixed] - Internal Server Error When Using Search Bar in Adjustment Section
* #308 [fixed] - Internal Server Error When Generating Receipt with Negative Demand Value
* #307 [fixed] - Destination Package Displays Index Value Instead of Name Upon Location Selection
* #306 [fixed] - Internal Server Error When Creating a New Storage Category
* #296 [fixed] - Exceptional Error While Creating a New Company with Logo Image
* #294 [fixed] - Internal Server Error When Adding Vendor Price Inside Product
* #293 [fixed] - Internal Server Error When Deleting Vendor Price Inside Product
* #292 [fixed] - Internal Server Error When Confirming Order in Quotation
* #289 [fixed] - Internal Server Error When Adding Duplicate Product Capacity in Storage Category
* #288 [fixed] - Internal Server Error When Adding Duplicate Package Type Capacity in Storage Category
* #287 [fixed] - Internal Server Error When Adding a New Warehouse Location with Certain Location Types
* #283 [fixed] - Internal Server Error When Adding Replenishment Under Procurement
* #275 [fixed] - Product edit on customer page redirected to vendor's product edit page #275
* #274 [fixed] - Internal server error when clicking on preview button on edit invoice page #274
* #271 [fixed] - Internal server error when deleting a receipt on the edit receipt page #271
* #270 [fixed] - Internal server error when confirming back orders before validating receipts #270
* #267 [fixed] - Internal server error when validating a receipt after deleting a warehouse #267
* #266 [fixed] - Internal server error when force deleting a warehouse instead of validation message #266
* #265 [fixed] - Internal server error when creating operation type in configuration #265
* #264 [fixed] - Product moves can be deleted after validation in inventory operations #264
* #257 [fixed] - Internal server error when creating a receipt with null operation type #257
* #253 [fixed] - Internal server error when creating a new invoice: missing method `calculateDateMaturity` #253
* #252 [fixed] - Error when uninstalling contacts plugin: "There are no commands defined in the 'contacts' namespace" #252
* #213 [fixed] - Installation error when installing inventories plugin before purchases plugin #213
* #204 [fixed] - Error running Laravel optimize command #204
* #198 [fixed] - Internal server error when adding a product to a category #198
* #195 [fixed] - Internal server error when changing parent of a parent category #195
* #194 [fixed] - Internal server error when deleting parent or root category #194
* #191 [fixed] - Internal server error when mass deleting products in inventory section #191
* #189 [fixed] - Random number displays as bank name after deleting associated bank #189
* #188 [fixed] - File does not exist at path when running `php artisan <plugin-name>:install` #188
* #187 [fixed] - Archived count shows zero despite containing data in industries section #187
* #186 [fixed] - Internal server error when forcing delete in archived contacts #186
* #184 [fixed] - Internal server error when saving blank default quotation validity #184
* #182 [fixed] - Variants toggle button not functioning in manage products settings #182
* #181 [fixed] - Discount toggle button not functioning in manage pricing settings #181
* #179 [fixed] - Exceptional error on adding skills in candidate edit page #179
* #178 [fixed] - Archived count increases after deleting activity plans, but no activity types are visible #178
* #174 [fixed] - Internal server error when manually adding a state #174
* #173 [fixed] - Newly created customer not visible on customers page #173
* #172 [fixed] - First product name displays as '6' in edit invoice page after sales order #172
* #169 [fixed] - Status toggle button not visible when creating/editing job position #169
* #165 [fixed] - Exceptional error when creating a UTM source with long name #165
* #164 [fixed] - Exceptional error when creating a UTM medium with long name #164
* #163 [fixed] - Incorrect success message displayed after deleting quotations #163
* #161 [fixed] - Internal server error when adding a product with zero price in quotation #161
* #160 [fixed] - Unable to install #160
* #159 [fixed] - 500 internal server error when creating a refuse reason with long name (no spaces) #159
* #158 [fixed] - 500 internal server error when creating a degree with long name (no spaces) #158
* #154 [fixed] - Incorrect success message displayed after deleting tax group #154
* #151 [fixed] - 500 internal server error when creating a tag with long name #151
* #150 [fixed] - Internal server error when creating tax without selecting tax group #150
* #148 [fixed] - 500 internal server error when saving activity type with long content #148
* #147 [fixed] - Payment term created with negative early discount values without validation #147
* #143 [fixed] - Default user missing after saving activity type in recruitment configurations #143
* #142 [fixed] - Disabled payment terms still visible in invoice and credit note creation #142
* #138 [fixed] - Incoterms exceeding three characters can be created #138
* #137 [fixed] - Duplicate bank account numbers allowed in configuration section #137
* #136 [fixed] - Add character validation for user name to prevent UI issues #136
* #134 [fixed] - Add character validation for team name to prevent UI issues #134
* #133 [fixed] - Internal server error when adding non-numeric long text in branch contact information #133
* #132 [fixed] - Internal server error when entering large text in memo field in customer payments #132
* #131 [fixed] - 500 internal server error when adding long text in company information #131
* #129 [fixed] - Amount field allows text input and causes internal server error in customer payments #129
* #128 [fixed] - Customer payments shows 'No Payments' even after successful payment creation #128
* #126 [fixed] - Creating company: city heading changes to address after filling address field #126
* #124 [fixed] - Color details not appearing on the view company page #124
* #107 [fixed] - Internal server error when exceeding weight limit in product creation #107
* #103 [fixed] - Product image not visible on products page after saving #103
* #100 [fixed] - Unnecessary time displayed in due date on invoice preview #100
* #91 [fixed] - Internal server error when selecting "10 days after end of next month" in payment term #91
* #90 [fixed] - Incorrect display of due date and payment term on invoice view page #90
* #88 [fixed] - Product name not visible when collapsing all in invoice creation #88
* #82 [fixed] - No default value for the project tag color #82
* #78 [fixed] - Global search error and its resolution #78
* #77 [fixed] - Install plugins error #77
* #30 [fixed] - Exception error in mega search admin panel #30
* #29 [fixed] - Tags section accepting emojis & random alphanumeric text #29
