
const submitBtn = document.getElementById('submit-text');
const additionalFields = document.getElementById('additional-fields');

function switchTab(mode) {
    const title = document.getElementById('form-title');
    const subtitle = document.getElementById('form-subtitle');
    const roleLabel = document.getElementById('role-label');

    const signinTab = document.getElementById('signin-tab');
    const signupTab = document.getElementById('signup-tab');

    if (mode === 'signup') {
        // Update Tabs
        signinTab.classList.remove('active');
        signupTab.classList.add('active');

        // Update Text
        title.innerText = "Create account";
        subtitle.innerText = "Get started with MUST-EMS today";
        roleLabel.innerText = "I am a";
        submitBtn.innerHTML = "Create Account →";
        submitBtn.value = "signup"; // important for PHP

        // Inject Full Name Field
        additionalFields.innerHTML = `
            <div class="input-field">
                <label>Full Name</label>
                <div class="input-inner">
                    <span class="prefix">👤</span>
                    <input type="text" name="full_name" placeholder="Enter Your Name" required>
                </div>
            </div>
        `;
    } else {
        // Update Tabs
        signupTab.classList.remove('active');
        signinTab.classList.add('active');

        // Update Text
        title.innerText = "Welcome back";
        subtitle.innerText = "Sign in to your account to continue";
        roleLabel.innerText = "Sign in as";
        submitBtn.innerHTML = "Sign In →";
        submitBtn.value = "signin"; // important for PHP

        // Clear Name Field
        additionalFields.innerHTML = "";
    }
}
//calender

const calendarGrid = document.getElementById('calendar-grid');
const monthYearLabel = document.getElementById('month-year');

function renderCalendar(month, year) {
    calendarGrid.innerHTML = ""; // Clear grid
    
    // Get first day of month and total days
    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    // Fill empty slots for previous month
    for (let i = 0; i < firstDay; i++) {
        const emptyDiv = document.createElement('div');
        emptyDiv.classList.add('calendar-day', 'empty');
        calendarGrid.appendChild(emptyDiv);
    }

    // Create days
    for (let day = 1; day <= daysInMonth; day++) {
        const dayDiv = document.createElement('div');
        dayDiv.classList.add('calendar-day');
        dayDiv.innerHTML = `<span class="day-number">${day}</span>`;
        
        // Example logic to add an event
        if (day === 15) {
            dayDiv.innerHTML += `<div class="event-bar">Tech Seminar</div>`;
        }

        calendarGrid.appendChild(dayDiv);
    }
}

// Initialize for current month
const now = new Date();
renderCalendar(now.getMonth(), now.getFullYear());


