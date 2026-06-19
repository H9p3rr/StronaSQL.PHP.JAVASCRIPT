document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
  
    var calendar = new FullCalendar.Calendar(calendarEl, {
      plugins: ['dayGrid', 'timeGrid', 'list'],
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
      },
      defaultDate: new Date(),
      navLinks: true,
      editable: true,
      eventLimit: true,
      events: [
        {
          title: 'Event 1',
          start: '2024-04-24'
        },
        {
          title: 'Event 2',
          start: '2024-04-25'
        }
        // more events here...
      ]
    });
    // Funkcja do pokazywania lub ukrywania kalendarza
function toggleCalendar(calendarId) {
    var calendar = document.getElementById(calendarId);
    if (calendar.style.display === "none") {
        calendar.style.display = "block";
    } else {
        calendar.style.display = "none";
    }
}


  
    calendar.render();
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
    
        if (calendarEl) {
            var calendar = new FullCalendar.Calendar(calendarEl, {
                // Konfiguracja kalendarza
            });
    
            calendar.render();
        }
    });
    
  });
  