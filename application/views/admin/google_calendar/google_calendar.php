<style>
    :root {
        --g-font: 'Poppins', sans-serif;
        --g-primary: #0177bc;
        --g-primary-dark: #015a8e;
        --g-glass: rgba(255, 255, 255, 0.95);
        --g-glass-border: #e2e8f0;
        --g-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .google-cal-wrapper {
        font-family: var(--g-font);
        color: #334155;
    }

    .gcal-auth-container {
        text-align: center;
        padding: 90px 40px;
        background: linear-gradient(135deg, #0177bc 0%, #00a8cc 100%);
        border-radius: 12px;
        margin: 20px 0;
        box-shadow: var(--g-shadow);
        position: relative;
        overflow: hidden;
    }

    .gcal-auth-main-icon {
        font-size: 80px;
        color: #fff;
        margin-bottom: 25px;
        display: block;
        text-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .gcal-auth-container h3 {
        color: #fff;
        font-weight: 600;
        font-size: 32px;
        margin-bottom: 15px;
    }

    .gcal-auth-container p {
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 35px;
        font-size: 16px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-google-premium {
        background: #fff;
        color: #0177bc;
        border: none;
        padding: 14px 35px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-google-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        background: #fdfdfd;
        color: #015a8e;
    }

    .gcal-connected-bar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .gcal-connected-bar .user-info {
        color: #1e293b;
        font-weight: 600;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gcal-connected-bar .user-info i {
        color: #10b981;
        font-size: 18px;
    }

    .btn-premium-danger {
        background: #ef4444;
        color: #fff;
        border-radius: 8px;
        padding: 8px 18px;
        font-weight: 600;
        border: none;
        font-size: 13px;
        transition: all 0.2s;
    }

    .btn-premium-danger:hover {
        background: #dc2626;
    }

    #google-calendar {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--g-shadow);
        border: 1px solid #e2e8f0;
    }

    /* FullCalendar Customization */
    .fc-header-toolbar {
        margin-bottom: 20px !important;
    }

    .fc-button {
        background: #fff !important;
        border: 1px solid #e2e8f0 !important;
        color: #475569 !important;
        box-shadow: none !important;
        font-weight: 500 !important;
        padding: 6px 14px !important;
        border-radius: 6px !important;
    }

    .fc-button-active {
        background: var(--g-primary) !important;
        color: #fff !important;
        border-color: var(--g-primary) !important;
    }

    .gcal-dashboard-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 20px;
    }

    @media (max-width: 992px) {
        .gcal-dashboard-layout {
            grid-template-columns: 1fr;
        }
    }

    .gcal-sidebar {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: var(--g-shadow);
        border: 1px solid #e2e8f0;
        height: fit-content;
    }

    .sidebar-section {
        margin-bottom: 30px;
    }

    .sidebar-section h4 {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        cursor: pointer;
    }

    .filter-label {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        font-weight: 500;
        color: #334155;
    }

    .filter-dot {
        width: 12px;
        height: 12px;
        border-radius: 3px;
    }

    .dot-google-cal {
        background: #4285F4;
    }

    .dot-google-tasks {
        background: #10b981;
    }

    .dot-hrm-events {
        background: #f59e0b;
    }

    .dot-hrm-tasks {
        background: #8b5cf6;
    }

    .dot-bd-holidays {
        background: #dc2626;
        /* Crimson for public holidays */
    }

    .custom-checkbox {
        width: 18px;
        height: 18px;
        border: 2px solid #cbd5e1;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    input:checked+.custom-checkbox {
        background: var(--g-primary);
        border-color: var(--g-primary);
    }

    input:checked+.custom-checkbox:after {
        content: '\f00c';
        font-family: FontAwesome;
        color: #fff;
        font-size: 10px;
    }
</style>

<div class="row google-cal-wrapper">
    <div class="col-md-12">
        <div class="box" style="border:none; background:transparent; box-shadow:none;">
            <div class="box-header" style="padding: 15px 0;">
                <h3 class="box-title" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                    <i class="fa fa-calendar-check-o" style="color: var(--g-primary); margin-right: 10px;"></i>
                    Google Calendar
                </h3>
                <div class="box-tools pull-right">
                    <a href="https://calendar.google.com" target="_blank" class="btn btn-default"
                        style="border-radius:8px; font-weight:600;">
                        <i class="fa fa-external-link"></i> Open Direct
                    </a>
                </div>
            </div>
            <div class="box-body" style="padding:0;">
                <!-- Auth Screen - shown before sign in -->
                <div id="gcal-auth-screen" class="gcal-auth-container">
                    <i class="fa fa-google gcal-auth-main-icon"></i>
                    <h3>Bring Your World Together</h3>
                    <p>Sync your Google Calendar to manage your private and professional life in one beautiful place.
                    </p>
                    <button id="gcal-signin-btn" class="btn-google-premium" onclick="handleGoogleSignIn()">
                        <i class="fa fa-google"></i> Sign in with Google
                    </button>
                </div>

                <!-- Loading Screen -->
                <div id="gcal-loading" class="gcal-loading" style="display:none;">
                    <i class="fa fa-spinner fa-spin"></i>
                    <p style="font-weight:600; font-size:18px;">Designing your calendar experience...</p>
                </div>

                <!-- Connected Bar + Calendar - shown after sign in -->
                <div id="gcal-calendar-container" style="display:none;">
                    <div class="gcal-connected-bar">
                        <span class="user-info">
                            <i class="fa fa-check-circle"></i>
                            Connected as: <strong id="gcal-user-email"></strong>
                        </span>
                        <div>
                            <button class="btn btn-primary"
                                style="border-radius:8px; font-weight:600; margin-right:5px;"
                                onclick="openAddEventModal()">
                                <i class="fa fa-plus"></i> New Event
                            </button>
                            <button class="btn-premium-danger" onclick="handleGoogleSignOut()">
                                <i class="fa fa-sign-out"></i> Disconnect
                            </button>
                        </div>
                    </div>

                    <div class="gcal-dashboard-layout">
                        <!-- Sidebar -->
                        <div class="gcal-sidebar">
                            <div class="sidebar-section">
                                <h4><i class="fa fa-filter"></i> Legend & Filters</h4>

                                <div class="filter-item" onclick="toggleFilter('google-cal')">
                                    <div class="filter-label">
                                        <div class="filter-dot dot-google-cal"></div>
                                        Google Calendar
                                    </div>
                                    <label class="mb-0">
                                        <input type="checkbox" id="filter-google-cal" checked hidden
                                            onchange="refreshUnifiedCalendar()">
                                        <div class="custom-checkbox"></div>
                                    </label>
                                </div>

                                <div class="filter-item" onclick="toggleFilter('google-tasks')">
                                    <div class="filter-label">
                                        <div class="filter-dot dot-google-tasks"></div>
                                        Google Tasks
                                    </div>
                                    <label class="mb-0">
                                        <input type="checkbox" id="filter-google-tasks" checked hidden
                                            onchange="refreshUnifiedCalendar()">
                                        <div class="custom-checkbox"></div>
                                    </label>
                                </div>

                                <div class="filter-item" onclick="toggleFilter('hrm-events')">
                                    <div class="filter-label">
                                        <div class="filter-dot dot-hrm-events"></div>
                                        HRM Events
                                    </div>
                                    <label class="mb-0">
                                        <input type="checkbox" id="filter-hrm-events" checked hidden
                                            onchange="refreshUnifiedCalendar()">
                                        <div class="custom-checkbox"></div>
                                    </label>
                                </div>

                                <div class="filter-item" onclick="toggleFilter('hrm-tasks')">
                                    <div class="filter-label">
                                        <div class="filter-dot dot-hrm-tasks"></div>
                                        HRM To-Do
                                    </div>
                                    <label class="mb-0">
                                        <input type="checkbox" id="filter-hrm-tasks" checked hidden
                                            onchange="refreshUnifiedCalendar()">
                                        <div class="custom-checkbox"></div>
                                    </label>
                                </div>

                                <div class="filter-item" onclick="toggleFilter('bd-holidays')">
                                    <div class="filter-label">
                                        <div class="filter-dot dot-bd-holidays"></div>
                                        Bangladesh Holidays
                                    </div>
                                    <label class="mb-0">
                                        <input type="checkbox" id="filter-bd-holidays" checked hidden
                                            onchange="refreshUnifiedCalendar()">
                                        <div class="custom-checkbox"></div>
                                    </label>
                                </div>

                                <div class="filter-item" onclick="toggleFilter('my-attendance')">
                                    <div class="filter-label">
                                        <div class="filter-dot" style="background:#f97316;"></div>
                                        My Attendance
                                    </div>
                                    <label class="mb-0">
                                        <input type="checkbox" id="filter-my-attendance" checked hidden
                                            onchange="refreshUnifiedCalendar()">
                                        <div class="custom-checkbox"></div>
                                    </label>
                                </div>

                                <div class="filter-item" onclick="toggleFilter('my-leaves')">
                                    <div class="filter-label">
                                        <div class="filter-dot" style="background:#a855f7;"></div>
                                        My Leaves
                                    </div>
                                    <label class="mb-0">
                                        <input type="checkbox" id="filter-my-leaves" checked hidden
                                            onchange="refreshUnifiedCalendar()">
                                        <div class="custom-checkbox"></div>
                                    </label>
                                </div>
                            </div>

                            <div class="sidebar-section">
                                <h4><i class="fa fa-info-circle"></i> Summary</h4>
                                <div style="font-size: 13px; color: #64748b;">
                                    <p style="margin-bottom:8px;"><i class="fa fa-calendar-o" style="width:18px;"></i>
                                        Total Items: <span id="stats-total-count">0</span></p>
                                    <p style="margin-bottom:0;"><i class="fa fa-clock-o" style="width:18px;"></i> Zone:
                                        <span id="user-tz-label"><?php echo $system_timezone; ?></span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Calendar Main -->
                        <div id="google-calendar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Event Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius:15px; border:none; box-shadow: var(--g-shadow);">
            <div class="modal-header"
                style="background:#f8fafc; border-bottom: 1px solid #e2e8f0; border-radius:15px 15px 0 0;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" style="font-weight:700; color:#1e293b;"><i class="fa fa-plus-circle"
                        style="color:var(--g-primary);"></i> Create New Event</h4>
            </div>
            <div class="modal-body">
                <form id="add-event-form">
                    <div class="form-group">
                        <label style="font-weight:600; color:#475569;">Type</label>
                        <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons"
                            style="display:flex; gap:10px;">
                            <label class="btn btn-default active"
                                style="flex:1; border-radius:8px; border:1px solid #e2e8f0;">
                                <input type="radio" name="item-type" value="event" checked
                                    onchange="toggleItemType('event')"> <i class="fa fa-calendar"></i> Event
                            </label>
                            <label class="btn btn-default" style="flex:1; border-radius:8px; border:1px solid #e2e8f0;">
                                <input type="radio" name="item-type" value="task" onchange="toggleItemType('task')"> <i
                                    class="fa fa-tasks"></i> Task
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600; color:#475569;" id="label-title">Event Title</label>
                        <input type="text" id="new-event-title" class="form-control" placeholder="What's happening?"
                            required style="border-radius:8px; padding:12px;">
                    </div>
                    <div class="row">
                        <div class="col-md-6" id="start-date-container">
                            <div class="form-group">
                                <label style="font-weight:600; color:#475569;" id="label-start">Start Date &
                                    Time</label>
                                <input type="datetime-local" id="new-event-start" class="form-control" required
                                    style="border-radius:8px;">
                            </div>
                        </div>
                        <div class="col-md-6" id="end-date-container">
                            <div class="form-group">
                                <label style="font-weight:600; color:#475569;">End Date & Time</label>
                                <input type="datetime-local" id="new-event-end" class="form-control" required
                                    style="border-radius:8px;">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label style="font-weight:600; color:#475569;">Description (Optional)</label>
                        <textarea id="new-event-desc" class="form-control" rows="3" placeholder="Add some details..."
                            style="border-radius:8px;"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:none; padding:20px;">
                <button type="button" class="btn btn-link" data-dismiss="modal"
                    style="color:#64748b; font-weight:600;">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createNewEvent()"
                    style="border-radius:8px; padding:10px 25px; font-weight:600; background:var(--g-primary);">Save
                    Event</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="eventDetailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #4285F4; color: #fff;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:1;">
                    <span>&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-calendar-check-o"></i> <span id="modal-event-title"></span></h4>
            </div>
            <div class="modal-body">
                <table class="table table-borderless" style="margin:0;">
                    <tr id="modal-date-row">
                        <td style="width:35px;"><i class="fa fa-clock-o text-primary"></i></td>
                        <td id="modal-event-date"></td>
                    </tr>
                    <tr id="modal-location-row" style="display:none;">
                        <td><i class="fa fa-map-marker text-danger"></i></td>
                        <td id="modal-event-location"></td>
                    </tr>
                    <tr id="modal-desc-row" style="display:none;">
                        <td><i class="fa fa-align-left text-muted"></i></td>
                        <td id="modal-event-description"></td>
                    </tr>
                    <tr id="modal-calendar-row">
                        <td><i class="fa fa-calendar text-success"></i></td>
                        <td id="modal-event-calendar"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" id="btn-mark-complete" class="btn btn-success" style="display:none;"
                    onclick="markTaskComplete()">
                    <i class="fa fa-check-circle"></i> Mark as Complete
                </button>
                <a id="modal-event-link" href="#" target="_blank" class="btn btn-primary">
                    <i class="fa fa-external-link"></i> Open in Google Calendar
                </a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Google Identity Services -->
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="https://apis.google.com/js/api.js" async defer></script>

<script>
    // ============================================================
    // CONFIGURATION - Replace with your Google Cloud OAuth Client ID
    // To get this:
    // 1. Go to https://console.cloud.google.com/
    // 2. Create a project (or select existing)
    // 3. Enable "Google Calendar API"
    // 4. Go to Credentials > Create Credentials > OAuth 2.0 Client ID
    // 5. Application type: Web application
    // 6. Add authorized JavaScript origin: http://localhost (or your domain)
    // 7. Copy the Client ID here
    // ============================================================
    const GOOGLE_CLIENT_ID = '<?php echo isset($google_client_id) ? $google_client_id : ""; ?>';
    const SCOPES = 'https://www.googleapis.com/auth/calendar.readonly https://www.googleapis.com/auth/calendar.events https://www.googleapis.com/auth/tasks.readonly https://www.googleapis.com/auth/userinfo.email https://www.googleapis.com/auth/userinfo.profile';

    let tokenClient;
    const systemTimezone = "<?php echo $system_timezone; ?>";
    const TZ_OFFSET = '+06:00'; // Asia/Dhaka — UTC+6, no DST
    let currentUserEmail = null;
    let calendarEvents = [];
    let googleTasks = [];
    let hrmEvents = [];
    let hrmTasks = [];
    let bdHolidays = [];
    let myAttendance = [];
    let myLeaves = [];

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function () {
        if (!GOOGLE_CLIENT_ID || GOOGLE_CLIENT_ID === '') {
            showSetupInstructions();
            return;
        }

        initializeGoogleAuth();
        initTokenFromDatabase();
    });

    function showSetupInstructions() {
        document.getElementById('gcal-auth-screen').innerHTML = `
            <i class="fa fa-google" style="font-size:60px;color:#4285F4;margin-bottom:20px;"></i>
            <h3>Google Calendar API Setup Required</h3>
            <p style="max-width:600px;margin:0 auto 20px;">To use Google Calendar, you need a Google Cloud OAuth Client ID.</p>
            <div style="text-align:left;max-width:550px;margin:0 auto;background:#fff;padding:25px;border-radius:8px;border:1px solid #ddd;">
                <ol style="padding-left:20px;color:#555;line-height:2.2;">
                    <li>Go to <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Console</a></li>
                    <li>Create a project & enable <strong>Google Calendar API</strong></li>
                    <li>Configure <strong>OAuth consent screen</strong> (External, add your email as test user)</li>
                    <li>Go to <strong>Credentials</strong> → Create <strong>OAuth 2.0 Client ID</strong></li>
                    <li>Type: <strong>Web application</strong></li>
                    <li>Add <strong>${window.location.origin}</strong> as Authorized JavaScript Origin</li>
                    <li>Paste the Client ID below and click Save</li>
                </ol>
                <div style="margin-top:15px;">
                    <div class="input-group">
                        <input type="text" id="setup-client-id" class="form-control" placeholder="Paste your Google Client ID here...">
                        <span class="input-group-btn">
                            <button class="btn btn-primary" onclick="saveClientId()">
                                <i class="fa fa-save"></i> Save & Connect
                            </button>
                        </span>
                    </div>
                </div>
            </div>
        `;
    }

    function saveClientId() {
        let clientId = document.getElementById('setup-client-id').value.trim();
        if (!clientId) {
            alert('Please enter your Google Client ID');
            return;
        }
        $.post('<?php echo site_url("admin/google_calendar/save_client_id"); ?>', {
            client_id: clientId,
            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
        }, function (response) {
            location.reload();
        });
    }

    function initializeGoogleAuth() {
        try {
            tokenClient = google.accounts.oauth2.initTokenClient({
                client_id: GOOGLE_CLIENT_ID,
                scope: SCOPES,
                callback: handleTokenResponse,
            });
        } catch (e) {
            console.log('Google auth init waiting...', e);
            setTimeout(initializeGoogleAuth, 500);
        }
    }

    function handleGoogleSignIn() {
        if (!GOOGLE_CLIENT_ID || GOOGLE_CLIENT_ID === '') {
            alert('Please configure your Google Cloud OAuth Client ID first.');
            return;
        }
        if (tokenClient) {
            tokenClient.requestAccessToken();
        } else {
            alert('Google Auth is still loading. Please wait a moment and try again.');
        }
    }

    function handleTokenResponse(response) {
        if (response.error) {
            console.error('Token error:', response);
            alert('Failed to sign in with Google. Please try again.');
            return;
        }

        accessToken = response.access_token;
        showLoading();

        // Get user info and save to DB
        fetch('https://openidconnect.googleapis.com/v1/userinfo', {
            headers: { 'Authorization': 'Bearer ' + accessToken }
        })
            .then(r => r.json())
            .then(user => {
                currentUserEmail = user.email || user.name || 'Google User';
                $.post('<?php echo site_url("admin/google_calendar/save_token"); ?>', {
                    access_token: accessToken,
                    email: currentUserEmail,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                }, function () {
                    loadUnifiedDashboardData(currentUserEmail);
                });
            })
            .catch(err => {
                console.warn('Userinfo fetch failed:', err);
                loadUnifiedDashboardData('Google User');
            });
    }

    function initTokenFromDatabase() {
        $.getJSON('<?php echo site_url("admin/google_calendar/get_token"); ?>', function (data) {
            if (data && data.access_token) {
                accessToken = data.access_token;
                currentUserEmail = data.email;
                showLoading();
                validateAndLoadCalendar(currentUserEmail);
            }
        });
    }

    function handleGoogleSignOut() {
        $.post('<?php echo site_url("admin/google_calendar/revoke_token"); ?>', {
            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
        }, function () {
            accessToken = null;
            showAuthScreen();
        });
    }

    function validateAndLoadCalendar(email) {
        // Test if saved token is still valid
        fetch('https://www.googleapis.com/calendar/v3/calendars/primary', {
            headers: { 'Authorization': 'Bearer ' + accessToken }
        })
            .then(r => {
                if (r.ok) {
                    loadUnifiedDashboardData(email);
                } else {
                    handleGoogleSignOut(); // Revoke if invalid
                }
            })
            .catch(() => showAuthScreen());
    }

    function showLoading() {
        document.getElementById('gcal-auth-screen').style.display = 'none';
        document.getElementById('gcal-loading').style.display = 'block';
        document.getElementById('gcal-calendar-container').style.display = 'none';
    }

    function showAuthScreen() {
        document.getElementById('gcal-auth-screen').style.display = 'block';
        document.getElementById('gcal-loading').style.display = 'none';
        document.getElementById('gcal-calendar-container').style.display = 'none';
    }

    function showCalendar(email) {
        document.getElementById('gcal-auth-screen').style.display = 'none';
        document.getElementById('gcal-loading').style.display = 'none';
        document.getElementById('gcal-calendar-container').style.display = 'block';
        document.getElementById('gcal-user-email').textContent = email;

        // Update Timezone label
        document.getElementById('user-tz-label').textContent = Intl.DateTimeFormat().resolvedOptions().timeZone;
    }

    async function loadUnifiedDashboardData(email) {
        showLoading();

        try {
            // Concurrent fetching for better performance
            await Promise.all([
                fetchGoogleCalendarEvents(),
                fetchGoogleTasks(),
                fetchHrmEvents(),
                fetchHrmTasks(),
                fetchBangladeshHolidays(),
                fetchMyAttendance(),
                fetchMyLeaves()
            ]);

            showCalendar(email);
            refreshUnifiedCalendar();
        } catch (err) {
            console.error('Data sync failed:', err);
            // Even if one fails, try to show the rest
            showCalendar(email);
            refreshUnifiedCalendar();
        }
    }

    async function fetchGoogleCalendarEvents() {
        let timeMin = moment().subtract(1, 'months').toISOString();
        let timeMax = moment().add(3, 'months').toISOString();

        let url = 'https://www.googleapis.com/calendar/v3/calendars/primary/events?' + new URLSearchParams({
            timeMin: timeMin,
            timeMax: timeMax,
            singleEvents: true,
            orderBy: 'startTime',
            maxResults: 500
        });

        try {
            const r = await fetch(url, { headers: { 'Authorization': 'Bearer ' + accessToken } });
            const data = await r.json();

            if (data.error) throw new Error(data.error.message);

            calendarEvents = (data.items || []).map(event => {
                // Timezone Fix: Explicitly localizing the UTC date from Google
                let start = event.start.dateTime || event.start.date;
                let end = event.end.dateTime || event.end.date;

                return {
                    id: event.id,
                    source: 'google-cal',
                    title: event.summary || '(No title)',
                    start: moment(start).format(), // Preserve offset from Google (no .local() double-convert)
                    end: moment(end).format(),
                    allDay: !event.start.dateTime,
                    backgroundColor: '#4285F4',
                    borderColor: '#3367D6',
                    textColor: '#fff',
                    extendedProps: {
                        description: event.description || '',
                        location: event.location || '',
                        htmlLink: event.htmlLink || '',
                        calendarName: 'Google Calendar'
                    }
                };
            });
        } catch (e) {
            console.error('Google Calendar fetch error:', e);
            calendarEvents = [];
        }
    }

    async function fetchBangladeshHolidays() {
        // Public Holiday Calendar for Bangladesh
        const calendarId = 'en.bd#holiday@group.v.calendar.google.com';
        let timeMin = moment().subtract(1, 'months').toISOString();
        let timeMax = moment().add(11, 'months').toISOString(); // Show full year holidays

        let url = `https://www.googleapis.com/calendar/v3/calendars/${encodeURIComponent(calendarId)}/events?` + new URLSearchParams({
            timeMin: timeMin,
            timeMax: timeMax,
            singleEvents: true,
            orderBy: 'startTime'
        });

        try {
            const r = await fetch(url, { headers: { 'Authorization': 'Bearer ' + accessToken } });
            const data = await r.json();

            if (data.error) throw new Error(data.error.message);

            bdHolidays = (data.items || []).map(event => {
                let start = event.start.dateTime || event.start.date;
                return {
                    id: 'bdh-' + event.id,
                    source: 'bd-holidays',
                    title: '[Holiday] ' + event.summary,
                    start: moment(start).format(), // Preserve offset, no double-convert
                    allDay: true,
                    backgroundColor: '#dc2626', // Crimson
                    borderColor: '#991b1b',
                    textColor: '#fff',
                    extendedProps: {
                        description: event.description || 'Public Holiday in Bangladesh',
                        calendarName: 'Bangladesh Public Holidays'
                    }
                };
            });
        } catch (e) {
            console.error('Bangladesh Holidays fetch error:', e);
            bdHolidays = [];
        }
    }

    async function fetchMyAttendance() {
        try {
            const r = await fetch('<?php echo base_url("admin/google_calendar/get_my_attendance"); ?>');
            const data = await r.json();
            myAttendance = (data || []).map(rec => {
                let bg = '#f97316', border = '#ea580c';
                const s = (rec.status || '').toLowerCase();
                if (s === 'present') { bg = '#22c55e'; border = '#16a34a'; }
                else if (s === 'absent') { bg = '#ef4444'; border = '#dc2626'; }
                else if (s === 'halfday') { bg = '#f59e0b'; border = '#d97706'; }
                else if (s === 'holiday' || s === 'off day') { bg = '#94a3b8'; border = '#64748b'; }
                else if (s === 'leave') { bg = '#a855f7'; border = '#9333ea'; }

                let timeStr = '';
                if (rec.clock_in) timeStr += ' In:' + moment(rec.clock_in).format('h:mm A');
                if (rec.clock_out) timeStr += ' Out:' + moment(rec.clock_out).format('h:mm A');
                const lateTag = rec.late_status == 1 ? ' ⚠' : '';

                return {
                    id: 'att-' + rec.attendance_date,
                    source: 'my-attendance',
                    title: (rec.status || 'Attendance') + timeStr + lateTag,
                    start: rec.attendance_date,
                    allDay: true,
                    backgroundColor: bg,
                    borderColor: border,
                    textColor: '#fff',
                    extendedProps: {
                        description: 'Status: ' + rec.status + timeStr,
                        calendarName: 'My Attendance'
                    }
                };
            });
        } catch (e) {
            console.error('Attendance fetch error:', e);
            myAttendance = [];
        }
    }

    async function fetchMyLeaves() {
        try {
            const r = await fetch('<?php echo base_url("admin/google_calendar/get_my_leaves"); ?>');
            const data = await r.json();
            const statusLabel = { '1': 'Pending', '2': 'Approved', '3': 'Rejected' };
            const statusBg = { '1': '#f59e0b', '2': '#a855f7', '3': '#ef4444' };
            const statusBd = { '1': '#d97706', '2': '#9333ea', '3': '#dc2626' };
            myLeaves = (data || []).map(leave => {
                const sLabel = statusLabel[String(leave.status)] || 'Leave';
                const bg = statusBg[String(leave.status)] || '#a855f7';
                const bd = statusBd[String(leave.status)] || '#9333ea';
                const halfTag = leave.is_half_day == 1 ? ' (Half)' : '';
                return {
                    id: 'leave-' + leave.leave_id,
                    source: 'my-leaves',
                    title: '[Leave] ' + sLabel + halfTag,
                    start: leave.from_date,
                    end: leave.to_date,
                    allDay: true,
                    backgroundColor: bg,
                    borderColor: bd,
                    textColor: '#fff',
                    extendedProps: {
                        description: 'Leave ' + sLabel + halfTag + (leave.reason ? ': ' + leave.reason : ''),
                        calendarName: 'My Leaves'
                    }
                };
            });
        } catch (e) {
            console.error('Leave fetch error:', e);
            myLeaves = [];
        }
    }

    async function fetchGoogleTasks() {
        try {
            const r = await fetch('https://tasks.googleapis.com/tasks/v1/lists/@default/tasks', {
                headers: { 'Authorization': 'Bearer ' + accessToken }
            });
            const data = await r.json();

            googleTasks = (data.items || []).map(task => {
                return {
                    id: 'gtask-' + task.id,
                    source: 'google-tasks',
                    title: 'Task: ' + task.title,
                    start: task.due ? moment(task.due).local().format() : moment().format('YYYY-MM-DD'),
                    allDay: true,
                    backgroundColor: '#10b981',
                    borderColor: '#059669',
                    textColor: '#fff',
                    extendedProps: {
                        description: task.notes || 'No description provided.',
                        status: task.status,
                        calendarName: 'Google Tasks'
                    }
                };
            });
        } catch (e) {
            console.error('Google Tasks error:', e);
            googleTasks = [];
        }
    }

    async function fetchHrmEvents() {
        try {
            const r = await fetch('<?php echo site_url("admin/google_calendar/get_hrm_events"); ?>');
            const data = await r.json();

            hrmEvents = (data || []).map(event => {
                return {
                    id: 'hrme-' + event.id,
                    source: 'hrm-events',
                    title: '[HRM] ' + event.title,
                    start: moment(event.start).format(), // HRM is already local
                    end: moment(event.end).format(),
                    backgroundColor: '#f59e0b',
                    borderColor: '#d97706',
                    textColor: '#fff',
                    extendedProps: {
                        description: event.description || '',
                        location: event.location || '',
                        calendarName: 'Smart HRM Events'
                    }
                };
            });
        } catch (e) {
            console.error('HRM Events error:', e);
            hrmEvents = [];
        }
    }

    async function fetchHrmTasks() {
        try {
            const r = await fetch('<?php echo site_url("admin/google_calendar/get_hrm_tasks"); ?>');
            const data = await r.json();

            hrmTasks = (data || []).map(task => {
                return {
                    id: 'hrmt-' + task.id,
                    source: 'hrm-tasks',
                    title: '[To-Do] ' + task.title,
                    start: moment(task.start).format(),
                    allDay: true,
                    backgroundColor: '#8b5cf6',
                    borderColor: '#7c3aed',
                    textColor: '#fff',
                    extendedProps: {
                        description: 'HRM Personal Task',
                        status: task.status == 1 ? 'Completed' : 'Pending',
                        calendarName: 'HRM To-Do List'
                    }
                };
            });
        } catch (e) {
            console.error('HRM Tasks error:', e);
            hrmTasks = [];
        }
    }

    function toggleFilter(source) {
        const cb = document.getElementById('filter-' + source);
        cb.checked = !cb.checked;
        refreshUnifiedCalendar();
    }

    function refreshUnifiedCalendar() {
        let allData = [];

        if (document.getElementById('filter-google-cal').checked) allData = allData.concat(calendarEvents);
        if (document.getElementById('filter-google-tasks').checked) allData = allData.concat(googleTasks);
        if (document.getElementById('filter-hrm-events').checked) allData = allData.concat(hrmEvents);
        if (document.getElementById('filter-hrm-tasks').checked) allData = allData.concat(hrmTasks);
        if (document.getElementById('filter-bd-holidays').checked) allData = allData.concat(bdHolidays);
        if (document.getElementById('filter-my-attendance').checked) allData = allData.concat(myAttendance);
        if (document.getElementById('filter-my-leaves').checked) allData = allData.concat(myLeaves);

        // Update stats
        document.getElementById('stats-total-count').textContent = allData.length;

        initFullCalendar(allData);
    }


    function initFullCalendar(eventsData) {
        if (!eventsData) eventsData = [];

        if (typeof $ === 'undefined' || typeof $.fn.fullCalendar === 'undefined') {
            setTimeout(() => initFullCalendar(eventsData), 500);
            return;
        }

        $('#google-calendar').fullCalendar('destroy');
        $('#google-calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay,listWeek'
            },
            defaultView: 'month',
            timezone: 'local',
            events: eventsData,
            selectable: true,
            selectHelper: true,
            select: function (start, end) {
                document.getElementById('add-event-form').reset();
                // Force Asia/Dhaka offset so the input shows local time, not UTC
                const startStr = moment(start).utcOffset(TZ_OFFSET).format('YYYY-MM-DDTHH:mm');
                const endStr = moment(end).utcOffset(TZ_OFFSET).format('YYYY-MM-DDTHH:mm');
                document.getElementById('new-event-start').value = startStr;
                document.getElementById('new-event-end').value = endStr;
                $('#addEventModal').modal('show');
            },
            eventClick: function (event) {
                showEventDetail(event);
            },
            eventRender: function (event, element) {
                if (event.extendedProps && event.extendedProps.location) {
                    element.attr('title', event.title + ' - ' + event.extendedProps.location);
                }
                // Visual indicator for source
                if (event.source === 'google-tasks' || event.source === 'hrm-tasks') {
                    element.find('.fc-title').prepend('<i class="fa fa-tasks"></i> ');
                }
            },
            height: 700,
            timeFormat: 'h:mm A',
            displayEventTime: true,
            displayEventEnd: true,
            buttonText: {
                today: 'Today', month: 'Month', week: 'Week', day: 'Day', list: 'List'
            }
        });
    }

    function toggleItemType(type) {
        const labelTitle = document.getElementById('label-title');
        const endDateContainer = document.getElementById('end-date-container');

        if (type === 'task') {
            labelTitle.textContent = 'Task Title';
            endDateContainer.style.display = 'none';
        } else {
            labelTitle.textContent = 'Event Title';
            endDateContainer.style.display = 'block';
        }
    }

    function openAddEventModal() {
        document.getElementById('add-event-form').reset();
        toggleItemType('event');
        // Compute current Dhaka time: UTC + 6 hours
        const nowUtc = new Date();
        const dhakaMs = nowUtc.getTime() + (6 * 60 * 60 * 1000);
        const dhakaNow = new Date(dhakaMs);
        const dhakaLater = new Date(dhakaMs + (60 * 60 * 1000));
        function toInputFormat(d) {
            return d.toISOString().slice(0, 16); // "YYYY-MM-DDTHH:mm"
        }
        document.getElementById('new-event-start').value = toInputFormat(dhakaNow);
        document.getElementById('new-event-end').value = toInputFormat(dhakaLater);
        $('#addEventModal').modal('show');
    }

    function createNewEvent() {
        const type = document.querySelector('input[name="item-type"]:checked').value;
        const title = document.getElementById('new-event-title').value;
        const start = document.getElementById('new-event-start').value;
        const end = document.getElementById('new-event-end').value;
        const desc = document.getElementById('new-event-desc').value;

        if (!title || !start) {
            alert('Please fill in title and start time.');
            return;
        }

        // Disable button to prevent double click
        const saveBtn = document.querySelector('#addEventModal .btn-primary');
        const originalBtnText = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Saving...';

        if (type === 'task') {
            saveGoogleTask(title, start, desc, saveBtn, originalBtnText);
        } else {
            saveGoogleEvent(title, start, end, desc, saveBtn, originalBtnText);
        }
    }

    function saveGoogleEvent(title, start, end, desc, saveBtn, originalBtnText) {
        // start/end are like "2026-02-18T23:24" from the datetime-local input
        // They represent Dhaka local time. Append +06:00 to make it explicit RFC3339.
        function toRFC3339(datetimeStr) {
            return datetimeStr + ':00+06:00';
        }

        const eventData = {
            'summary': title,
            'description': desc,
            'start': {
                'dateTime': toRFC3339(start),
                'timeZone': 'Asia/Dhaka'
            },
            'end': {
                'dateTime': toRFC3339(end),
                'timeZone': 'Asia/Dhaka'
            }
        };

        fetch('https://www.googleapis.com/calendar/v3/calendars/primary/events', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + accessToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(eventData)
        })
            .then(r => finalizeSave(r, saveBtn, originalBtnText))
            .catch(err => handleSaveError(err, saveBtn, originalBtnText));
    }

    function saveGoogleTask(title, start, desc, saveBtn, originalBtnText) {
        // For tasks, Google uses RFC3339. We'll send it with local offset.
        const taskData = {
            'title': title,
            'notes': desc,
            'due': moment(start).format('YYYY-MM-DDTHH:mm:ssZ')
        };

        fetch('https://tasks.googleapis.com/tasks/v1/lists/@default/tasks', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + accessToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(taskData)
        })
            .then(r => finalizeSave(r, saveBtn, originalBtnText))
            .catch(err => handleSaveError(err, saveBtn, originalBtnText));
    }

    function markTaskComplete() {
        const btn = document.getElementById('btn-mark-complete');
        const taskId = btn.getAttribute('data-task-id');
        if (!taskId) return;

        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Updating...';

        fetch(`https://tasks.googleapis.com/tasks/v1/lists/@default/tasks/${taskId}`, {
            method: 'PATCH',
            headers: {
                'Authorization': 'Bearer ' + accessToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 'status': 'completed' })
        })
            .then(r => {
                if (r.ok) {
                    $('#eventDetailModal').modal('hide');
                    loadUnifiedDashboardData(currentUserEmail);
                } else {
                    alert('Failed to update task status.');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa fa-check-circle"></i> Mark as Complete';
                }
            })
            .catch(err => {
                console.error('Task update error:', err);
                btn.disabled = false;
            });
    }

    function finalizeSave(r, saveBtn, originalBtnText) {
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalBtnText;
        $('#addEventModal').modal('hide');

        if (r.ok) {
            loadUnifiedDashboardData(currentUserEmail);
        } else {
            r.json().then(err => {
                console.error('Save error:', err);
                alert('Failed to save: ' + (err.error.message || 'Unknown error'));
            });
        }
    }

    function handleSaveError(err, saveBtn, originalBtnText) {
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalBtnText;
        $('#addEventModal').modal('hide');
        console.error('Fetch error:', err);
        alert('Communication error with Google APIs.');
    }

    function showEventDetail(event) {
        document.getElementById('modal-event-title').textContent = event.title;

        // Format date
        let dateStr = '';
        if (event.allDay) {
            dateStr = moment(event.start).format('dddd, MMMM D, YYYY');
            if (event.end && moment(event.end).diff(moment(event.start), 'days') > 1) {
                dateStr += ' — ' + moment(event.end).subtract(1, 'day').format('dddd, MMMM D, YYYY');
            }
            dateStr += ' (All day)';
        } else {
            dateStr = moment(event.start).format('dddd, MMMM D, YYYY [at] h:mm A');
            if (event.end) {
                dateStr += ' — ' + moment(event.end).format('h:mm A');
            }
        }
        document.getElementById('modal-event-date').textContent = dateStr;

        // Location
        let locRow = document.getElementById('modal-location-row');
        if (event.extendedProps.location) {
            locRow.style.display = '';
            document.getElementById('modal-event-location').textContent = event.extendedProps.location;
        } else {
            locRow.style.display = 'none';
        }

        // Description
        let descRow = document.getElementById('modal-desc-row');
        if (event.extendedProps.description) {
            descRow.style.display = '';
            document.getElementById('modal-event-description').innerHTML = event.extendedProps.description;
        } else {
            descRow.style.display = 'none';
        }

        // Calendar name
        document.getElementById('modal-event-calendar').textContent = event.extendedProps.calendarName || 'Unified Calendar';

        // Task Completion Button handling
        const completeBtn = document.getElementById('btn-mark-complete');
        if (event.source === 'google-tasks' && event.extendedProps.status !== 'completed') {
            const rawTaskId = event.id.replace('gtask-', '');
            completeBtn.setAttribute('data-task-id', rawTaskId);
            completeBtn.style.display = '';
            completeBtn.disabled = false;
            completeBtn.innerHTML = '<i class="fa fa-check-circle"></i> Mark as Complete';
        } else {
            completeBtn.style.display = 'none';
        }

        // Link
        let linkBtn = document.getElementById('modal-event-link');
        if (event.extendedProps.htmlLink) {
            linkBtn.href = event.extendedProps.htmlLink;
            linkBtn.style.display = '';
        } else {
            linkBtn.style.display = 'none';
        }

        $('#eventDetailModal').modal('show');
    }

    // Final closing bracket for the script
</script>