// Form validation function for Login and Sign-up
document.addEventListener('DOMContentLoaded', () => {

    // Login Form Validation
    const loginForm = document.querySelector('form[action="dashboard.html"]');
  
    if (loginForm) {
      loginForm.addEventListener('submit', function (e) {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
  
        if (!validateEmail(email)) {
          alert('Please enter a valid email address.');
          e.preventDefault(); // Prevent form submission if validation fails
        } else if (password.length < 6) {
          alert('Password must be at least 6 characters long.');
          e.preventDefault();
        }
      });
    }
  
    // Sign-up Form Validation (if exists)
    const signUpForm = document.querySelector('form[action="signup-process.html"]');
  
    if (signUpForm) {
      signUpForm.addEventListener('submit', function (e) {
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm-password').value;
  
        if (!validateEmail(email)) {
          alert('Please enter a valid email address.');
          e.preventDefault();
        } else if (password.length < 6) {
          alert('Password must be at least 6 characters long.');
          e.preventDefault();
        } else if (password !== confirmPassword) {
          alert('Passwords do not match.');
          e.preventDefault();
        }
      });
    }
  
    // Helper function to validate email format
    function validateEmail(email) {
      const re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
      return re.test(String(email).toLowerCase());
    }
  });
 
  document.getElementById('contactForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const name = document.getElementById('name').value;
    const phone = document.getElementById('phone').value;
    const email = document.getElementById('email').value;
    const message = document.getElementById('message').value;

    if (name === "" || phone === "" || email === "" || message === "") {
        alert("Please fill out all fields");
        return;
    }

    alert("Form submitted successfully!");

    // Reset form
    document.getElementById('contactForm').reset();
});


//marketing
// Get the elements from the DOM
const vehicleTable = document.getElementById("vehicle-table").getElementsByTagName("tbody")[0];
const availableVehicleSpan = document.getElementById("available-vehicle");
const onRentSpan = document.getElementById("on-rent");
const returnTodaySpan = document.getElementById("return-today");
const leavingTodaySpan = document.getElementById("leaving-today");

// Input fields
const categoryInput = document.getElementById("category-input");
const brandInput = document.getElementById("brand-input");
const transmissionInput = document.getElementById("transmission-input");

// Initialize the pie chart
const ctx = document.getElementById('vehiclePieChart').getContext('2d');
let pieChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Available Vehicle', 'On Rent', 'Return Today', 'Leaving Today'],
        datasets: [{
            label: 'Vehicle Availability',
            data: [parseInt(availableVehicleSpan.textContent), parseInt(onRentSpan.textContent), 
                   parseInt(returnTodaySpan.textContent), parseInt(leavingTodaySpan.textContent)],
            backgroundColor: ['#4CAF50', '#FF5C5C', '#FFC107', '#03A9F4']
        }]
    },
    options: {
        responsive: true
    }
});

// Update pie chart data based on HTML span values
function updatePieChart() {
    pieChart.data.datasets[0].data = [
        parseInt(availableVehicleSpan.textContent),
        parseInt(onRentSpan.textContent),
        parseInt(returnTodaySpan.textContent),
        parseInt(leavingTodaySpan.textContent)
    ];
    pieChart.update();
}

// Add new row with input values and update pie chart
document.getElementById("add-row-btn").addEventListener("click", () => {
    const category = categoryInput.value;
    const brand = brandInput.value;
    const transmission = transmissionInput.value;

    if (category && brand && transmission) {
        const newRow = vehicleTable.insertRow();
        newRow.innerHTML = `
            <td>${category}</td>
            <td>${brand}</td>
            <td>${transmission}</td>
            <td>
                <button class="edit-btn">Edit</button>
                <button class="delete-btn">Delete</button>
            </td>
        `;

        // Clear the input fields
        categoryInput.value = '';
        brandInput.value = '';
        transmissionInput.value = '';

        // Increment available vehicle count
        availableVehicleSpan.textContent = parseInt(availableVehicleSpan.textContent) + 1;
        updatePieChart();
    } else {
        alert("Please fill in all fields");
    }
});

// Delete row and update pie chart
vehicleTable.addEventListener("click", (e) => {
    if (e.target.classList.contains("delete-btn")) {
        const row = e.target.closest("tr");
        row.remove();

        // Decrement available vehicle count
        availableVehicleSpan.textContent = parseInt(availableVehicleSpan.textContent) - 1;
        updatePieChart();
    }
});

// Edit row and allow modification of vehicle details
vehicleTable.addEventListener("click", (e) => {
    if (e.target.classList.contains("edit-btn")) {
        const row = e.target.closest("tr");
        const cells = row.getElementsByTagName("td");

        if (e.target.textContent === "Edit") {
            // Enable editing
            cells[0].innerHTML = <input type="text" value="${cells[0].textContent}">;
            cells[1].innerHTML = <input type="text" value="${cells[1].textContent}">;
            cells[2].innerHTML = <input type="text" value="${cells[2].textContent}">;
            e.target.textContent = "Save"; // Change button text to "Save"
        } else {
            // Save changes
            cells[0].textContent = cells[0].getElementsByTagName("input")[0].value;
            cells[1].textContent = cells[1].getElementsByTagName("input")[0].value;
            cells[2].textContent = cells[2].getElementsByTagName("input")[0].value;
            e.target.textContent = "Edit"; // Change button text back to "Edit"
        }
    }
});

// Initial update of the pie chart when the page loads
updatePieChart();
}