<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>SwiftDesk - Calendar</title>
    <meta name="description" content="Modern calendar for SwiftDesk" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    
    <!-- FullCalendar CSS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .calendar-container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .calendar-header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            padding: 32px 40px;
            color: white;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .header-left h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .header-left p {
            font-size: 15px;
            opacity: 0.9;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .btn-primary {
            background: white;
            color: #6366f1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .calendar-body {
            padding: 40px;
        }

        #calendar {
            background: white;
        }

        /* FullCalendar Custom Styling */
        .fc {
            font-family: 'Inter', sans-serif;
        }

        .fc-toolbar-title {
            font-size: 24px !important;
            font-weight: 700 !important;
            color: #1e293b;
        }

        .fc-button {
            background: #6366f1 !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 8px 16px !important;
            font-weight: 600 !important;
            text-transform: capitalize !important;
        }

        .fc-button:hover {
            background: #4f46e5 !important;
        }

        .fc-button-active {
            background: #4338ca !important;
        }

        .fc-daygrid-day {
            transition: all 0.2s ease;
        }

        .fc-daygrid-day:hover {
            background: #f8f9ff;
        }

        .fc-day-today {
            background: #f0f4ff !important;
        }

        .fc-event {
            border-radius: 6px !important;
            padding: 4px 8px !important;
            border: none !important;
            font-weight: 500 !important;
        }

        .fc-event-business {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%) !important;
        }

        .fc-event-personal {
            background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%) !important;
        }

        .fc-event-family {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%) !important;
        }

        .fc-event-holiday {
            background: linear-gradient(135deg, #10b981 0%, #14b8a6 100%) !important;
        }

        .fc-daygrid-day-number {
            color: #64748b;
            font-weight: 600;
            padding: 8px;
        }

        .fc-col-header-cell {
            background: #f8f9fa;
            padding: 12px 0;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        /* Event Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            margin-bottom: 24px;
        }

        .modal-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .modal-header p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 12px 16px;
            font-size: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            outline: none;
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn-full {
            flex: 1;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
        }

        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f4ff 100%);
            padding: 20px;
            border-radius: 16px;
            border: 2px solid #e0e7ff;
        }

        .stat-card h3 {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .stat-card p {
            font-size: 28px;
            font-weight: 700;
            color: #6366f1;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .calendar-header {
                padding: 24px 20px;
            }

            .header-left h1 {
                font-size: 24px;
            }

            .calendar-body {
                padding: 20px;
            }

            .modal-content {
                padding: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="calendar-container">
        <!-- Header -->
        <div class="calendar-header">
            <div class="header-content">
                <div class="header-left">
                    <h1>📅 Calendar</h1>
                    <p>Manage your schedule and events</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-secondary" onclick="window.location.href='/'">
                        ← Back to Login
                    </button>
                    <button class="btn btn-primary" onclick="openEventModal()">
                        + Add Event
                    </button>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="calendar-body">
            <!-- Quick Stats -->
            <div class="quick-stats">
                <div class="stat-card">
                    <h3>Total Events</h3>
                    <p id="totalEvents">0</p>
                </div>
                <div class="stat-card">
                    <h3>This Month</h3>
                    <p id="monthEvents">0</p>
                </div>
                <div class="stat-card">
                    <h3>Upcoming</h3>
                    <p id="upcomingEvents">0</p>
                </div>
            </div>

            <!-- Calendar -->
            <div id="calendar"></div>
        </div>
    </div>

    <!-- Event Modal -->
    <div class="modal" id="eventModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Event</h2>
                <p>Create a new calendar event</p>
            </div>
            <form id="eventForm" onsubmit="saveEvent(event)">
                <div class="form-group">
                    <label class="form-label" for="eventTitle">Event Title</label>
                    <input type="text" class="form-input" id="eventTitle" placeholder="Enter event title" required />
                </div>

                <div class="form-group">
                    <label class="form-label" for="eventCategory">Category</label>
                    <select class="form-select" id="eventCategory">
                        <option value="business">Business</option>
                        <option value="personal">Personal</option>
                        <option value="family">Family</option>
                        <option value="holiday">Holiday</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="eventStart">Start Date</label>
                    <input type="date" class="form-input" id="eventStart" required />
                </div>

                <div class="form-group">
                    <label class="form-label" for="eventEnd">End Date</label>
                    <input type="date" class="form-input" id="eventEnd" required />
                </div>

                <div class="form-group">
                    <label class="form-label" for="eventDescription">Description</label>
                    <textarea class="form-textarea" id="eventDescription" placeholder="Enter event description"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel btn-full" onclick="closeEventModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-full">Save Event</button>
                </div>
            </form>
        </div>
    </div>

    <!-- FullCalendar JS -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    
    <script>
        let calendar;
        let events = [
            {
                title: 'Team Meeting',
                start: new Date().toISOString().split('T')[0],
                className: 'fc-event-business',
                category: 'business'
            },
            {
                title: 'Project Deadline',
                start: new Date(Date.now() + 3 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
                className: 'fc-event-business',
                category: 'business'
            },
            {
                title: 'Family Dinner',
                start: new Date(Date.now() + 5 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
                className: 'fc-event-family',
                category: 'family'
            }
        ];

        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            
            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek,dayGridDay'
                },
                events: events,
                eventClick: function(info) {
                    alert('Event: ' + info.event.title);
                },
                height: 'auto',
                contentHeight: 600
            });
            
            calendar.render();
            updateStats();
        });

        function openEventModal() {
            document.getElementById('eventModal').classList.add('active');
            // Set default dates
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('eventStart').value = today;
            document.getElementById('eventEnd').value = today;
        }

        function closeEventModal() {
            document.getElementById('eventModal').classList.remove('active');
            document.getElementById('eventForm').reset();
        }

        function saveEvent(e) {
            e.preventDefault();
            
            const title = document.getElementById('eventTitle').value;
            const category = document.getElementById('eventCategory').value;
            const start = document.getElementById('eventStart').value;
            const end = document.getElementById('eventEnd').value;
            const description = document.getElementById('eventDescription').value;

            const newEvent = {
                title: title,
                start: start,
                end: end,
                className: 'fc-event-' + category,
                category: category,
                description: description
            };

            events.push(newEvent);
            calendar.addEvent(newEvent);
            updateStats();
            closeEventModal();
        }

        function updateStats() {
            const now = new Date();
            const currentMonth = now.getMonth();
            const currentYear = now.getFullYear();

            const monthEvents = events.filter(e => {
                const eventDate = new Date(e.start);
                return eventDate.getMonth() === currentMonth && eventDate.getFullYear() === currentYear;
            }).length;

            const upcomingEvents = events.filter(e => {
                const eventDate = new Date(e.start);
                return eventDate >= now;
            }).length;

            document.getElementById('totalEvents').textContent = events.length;
            document.getElementById('monthEvents').textContent = monthEvents;
            document.getElementById('upcomingEvents').textContent = upcomingEvents;
        }

        // Close modal when clicking outside
        document.getElementById('eventModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEventModal();
            }
        });
    </script>
</body>
</html>
