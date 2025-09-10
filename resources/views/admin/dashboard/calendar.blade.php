<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Event Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <style>
        /* Your existing CSS styles */
        :root {
            --primary: #8e44ad;
            --secondary: #ffc107;
            --dark: #1a1a1a;
            --darker: #121212;
            --light: #f8f9fa;
            --gray: #2d2d2d;
            --text: #e0e0e0;
            --success: #27ae60;
            --info: #3498db;
            --warning: #f39c12;
            --danger: #e74c3c;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, var(--darker) 0%, var(--dark) 100%);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--gray);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo h1 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(45deg, var(--secondary), var(--primary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .logo i {
            font-size: 32px;
            color: var(--secondary);
        }
        
        .controls {
            display: flex;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: #7d3c98;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(142, 68, 173, 0.3);
        }
        
        .btn-secondary {
            background: var(--gray);
            color: var(--text);
        }
        
        .btn-secondary:hover {
            background: #3d3d3d;
            transform: translateY(-2px);
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }
        
        .sidebar {
            background: var(--gray);
            border-radius: 16px;
            padding: 25px;
            height: fit-content;
        }
        
        .sidebar h3 {
            margin-bottom: 20px;
            font-size: 18px;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filters {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .filter-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .filter-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .filter-item.active {
            background: rgba(142, 68, 173, 0.2);
        }
        
        .color-badge {
            width: 15px;
            height: 15px;
            border-radius: 50%;
        }
        
        .badge-primary { background: var(--primary); }
        .badge-success { background: var(--success); }
        .badge-info { background: var(--info); }
        .badge-warning { background: var(--warning); }
        .badge-danger { background: var(--danger); }
        
        .calendar-container {
            background: var(--gray);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        #calendar {
            color: var(--text);
        }
        
        .fc-toolbar-title {
            color: var(--secondary);
            font-weight: 700;
        }
        
        .fc-button {
            background: var(--primary) !important;
            border: none !important;
            padding: 8px 16px !important;
            border-radius: 8px !important;
        }
        
        .fc-button:hover {
            background: #7d3c98 !important;
        }
        
        .fc-daygrid-day-number, 
        .fc-col-header-cell-cushion {
            color: var(--text);
        }
        
        .fc-day-other {
            background-color: #252525;
        }
        
        .event-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }
        
        .upcoming-events {
            margin-top: 40px;
        }
        
        .upcoming-events h3 {
            margin-bottom: 20px;
            font-size: 20px;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .event-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .event-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }
        
        .event-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .event-date {
            background: var(--primary);
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }
        
        .event-date .day {
            font-size: 20px;
            line-height: 1;
        }
        
        .event-date .month {
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .event-info {
            flex: 1;
        }
        
        .event-info h4 {
            margin-bottom: 5px;
            color: white;
        }
        
        .event-info p {
            font-size: 14px;
            color: #aaa;
        }
        
        .event-time {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--secondary);
            font-size: 14px;
        }
        
        footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            color: #777;
            font-size: 14px;
        }
        
        @media (max-width: 900px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                order: 2;
            }
            
            header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-calendar-alt"></i>
                <h1>Event Calendar</h1>
            </div>
           
        </header>
        
        <div class="main-content">
            <div class="sidebar">
                
                <div class="upcoming-events">
                    <h3><i class="fas fa-list"></i> Upcoming Events</h3>
                    <div class="event-list">
                        @foreach($upcomingEvents as $event)
                        <div class="event-card">
                            <div class="event-date">
                                <span class="day">{{ $event->date->format('d') }}</span>
                                <span class="month">{{ $event->date->format('M') }}</span>
                            </div>
                            <div class="event-info">
                                <h4>{{ $event->title }}</h4>
                                <p>{{ $event->description ?? 'No description' }}</p>
                            </div>
                            @if($event->time)
                            <div class="event-time">
                                <i class="far fa-clock"></i>
                                <span>{{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</span>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="calendar-container">
                <div id="calendar"></div>
            </div>
        </div>
        
        <footer>
            <p>© 2023 Event Calendar | Designed with <i class="fas fa-heart" style="color: #e74c3c;"></i></p>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Events data from Laravel backend
            var events = @json($events);

            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: events,
                eventDisplay: 'block',
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                },
                dayMaxEvents: 3,
                height: 'auto',
                themeSystem: 'standard',
                eventDidMount: function(info) {
                    // Add dot indicator to days with events
                    if (info.view.type === 'dayGridMonth') {
                        const dot = document.createElement('div');
                        dot.classList.add('event-dot');
                        dot.style.backgroundColor = info.event.backgroundColor;
                        
                        if (info.el.querySelector('.fc-daygrid-event-dot')) {
                            info.el.querySelector('.fc-daygrid-event-dot').replaceWith(dot);
                        } else {
                            info.el.querySelector('.fc-event-title-container').prepend(dot);
                        }
                    }
                }
            });

            calendar.render();
            
            // Filter functionality
            const filterItems = document.querySelectorAll('.filter-item');
            filterItems.forEach(item => {
                item.addEventListener('click', function() {
                    // Remove active class from all items
                    filterItems.forEach(i => i.classList.remove('active'));
                    // Add active class to clicked item
                    this.classList.add('active');
                    
                    // In a real app, you would filter events here
                });
            });
        });
    </script>
</body>
</html>