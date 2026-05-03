
const homeLoginBtn = document.querySelector('.login-register-btn');
const donateSuppliesBtn = document.querySelector('.donate-btn');
const findSuppliesBtn = document.querySelector('.find-btn');

if (homeLoginBtn) homeLoginBtn.onclick = () => window.location.href = "login.html";
if (donateSuppliesBtn) donateSuppliesBtn.onclick = () => window.location.href = "login.html";
if (findSuppliesBtn) findSuppliesBtn.onclick = () => window.location.href = "login.html";

// --- 2. LOGIN & ROLE SELECTION (login.html) ---
const roleButtons = document.querySelectorAll('.role-btn');
roleButtons.forEach(button => {
    button.addEventListener('click', () => {
        roleButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
    });
});

const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        if (!email || password.length < 8) {
            alert("Check your email or password (min 8 characters).");
            e.preventDefault();
        }
    });
}

// --- 3. DONOR DASHBOARD (donor dashboard.html) ---
const processBtn = document.getElementById('processBtn');
if (processBtn) {
    processBtn.onclick = () => {
        const age = document.getElementById('Age').value;
        const resultArea = document.getElementById('resultArea');
        let status = (age >= 18) ? "Adult Donor" : "Junior Donor";
        resultArea.innerHTML = `Registered as: ${status}`;
    };
}

// --- 4. SUBMIT DONATION FORM (submit donation form.html) ---
const donationForm = document.getElementById('donationForm');
if (donationForm) {
    donationForm.addEventListener('submit', (e) => {
        e.preventDefault();
        alert("Donation successfully submitted for verification!");
        donationForm.reset();
    });
}

// --- 5. RECIPIENT INVENTORY BROWSE & EMPTY STATE 
const searchInput = document.querySelector('.search-input');
const itemCards = document.querySelectorAll('.item-card');
const clearFiltersBtn = document.querySelector('.clear-filters-btn');
const setAlertsBtn = document.querySelector('.set-alerts-btn');

if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        itemCards.forEach(card => {
            const name = card.querySelector('.item-name').innerText.toLowerCase();
            card.style.display = name.includes(query) ? "block" : "none";
        });
    });
}

if (clearFiltersBtn) {
    clearFiltersBtn.onclick = () => {
        window.location.href = "recipient inventort browse.html";
    };
}

if (setAlertsBtn) {
    setAlertsBtn.onclick = () => {
        const email = prompt("Enter your email for stock alerts matching your search:");
        if (email) alert("Success! Alerts set for " + email);
    };
}

// --- 6. RECIPIENT REQUEST TRACKER (recipient request tracker.html) ---
const cancelLinks = document.querySelectorAll('.cancel-link');
cancelLinks.forEach(link => {
    link.onclick = (e) => {
        e.preventDefault();
        if (confirm("Are you sure you want to cancel this request?")) {
            link.closest('tr').remove();
        }
    };
});

// --- 7. ADMIN OPERATIONS DASHBOARD (admin dashboard.html) ---
const tabs = document.querySelectorAll('.ops-tab');
const sections = document.querySelectorAll('.admin-content');
const approveBtns = document.querySelectorAll('.approve-btn');
const rejectBtns = document.querySelectorAll('.reject-btn');

tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        sections.forEach(s => s.style.display = 'none');
        tab.classList.add('active');
        if(sections[index]) sections[index].style.display = 'block';
    });
});

// Admin approval visual feedback
approveBtns.forEach(btn => {
    btn.onclick = () => {
        const card = btn.closest('.queue-item');
        card.style.borderLeft = "10px solid #41a85f";
        btn.innerText = "Approved ✅";
        btn.disabled = true;
    };
});

// Admin rejection with mandatory reason
rejectBtns.forEach(btn => {
    btn.onclick = () => {
        const card = btn.closest('.queue-item');
        const reason = prompt("Enter rejection reason:");
        if (reason) {
            card.style.opacity = "0.3";
            card.style.pointerEvents = "none";
        }
    };
});