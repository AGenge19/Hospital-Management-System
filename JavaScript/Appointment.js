let appointments = [
    {
        apptId: 1;
        doctor: Chen;
        department: General Practice;
    }

    {
        apptId: 2;
        doctor: Makena;
        department: Cardiology;
    }

    {
        apptId: 3;
        doctor: Bradford;
        department: General Practice;
    }

];

function displayAppointments (list) {
    const container = document.getElementById('appointment.list');
    constainer.innerHTML = '';

    if (list.length === 0) {
        container.innerHTML = 'No appoitnemtns found';
        return();
    }

    function addAppointment(doctor, deparement, date, time) {
        const newAppt = {
            apptId : appoitment.length = 1
            doctor: doctor,
            deparement ; deparement
            date : date,
            time : time,
            status : 'requested'
        };
        appoitment.push(newAppt);
        displayAppointments(appoitment);

        document.addEventListener('DOMContentLoaded', function() {
            displayAppointments(appoitments);

            const filterButtons = document.querySelectorAll('.filter-btn');
            filterButtons.forEach(function(btn)) {
                btn.addEventListener('click', function() {
                    filterByStatus(this.dataset.status);
                })
            }
        })
    }
    
}