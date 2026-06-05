<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Vehicle Rental System - about</title>
    <link rel="stylesheet" href="exestyles.css">
</head>
<body>
    <div class="wrapper">
    <header>
        <img src="images/logo.png" alt="logo" class="logo" width="100px" height="40px" />
        <nav>
            <ul>
                <li><a href="/Vehicle Rental System/index.html">Home</a></li>
                <li><a href="/Vehicle Rental System/about.html">About</a></li>
                <li><a href="/Vehicle Rental System/contact.html">Contact</a></li>
                <li><a href="/Vehicle Rental System/carlist.html">CarList</a></li>
            </ul>
        </nav>
        <div class="auth-buttons">
          <a href="/Vehicle Rental System/signup.html"><button>Sign up</button></a>
          <a href="/Vehicle Rental System/login.html"><button>Log in</button></a>
        </div>
    </header>
    
    <main>
        
    <aside class="profile-section">
        <div id="prof">
    <h3>Executive</h3>
    </div>
    <div >
        <img src="pic17.png"  class="profile-picture" >
    <div>
    <p>Welcome, Executive! <br> <br> Easily manage your vehicle listings by adding, editing, or deleting entries. Keep your inventory update with just a few clicks to ensure a smooth and efficient process.</p>

    </div>
    <button class="logout-btn" onclick="redirectToLogin()">Log out</button>
</aside>

                <div class="table-container">
                    <h3>Available Vehicle Today</h3>
                    <table id="vehicle-table">
                        <thead>
                            <tr>
                                <th>Count</th> 
                                <th>Category</th> 
                                <th>Brand</th>
                                <th>Transmission</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody">
                            <?php
                            include 'config.php';

                            $query = "SELECT * FROM vehicle"; 
                            $result = $conn->query($query);
                            $count = 1; 

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $count++ . "</td>"; 
                                    echo "<td>" . htmlspecialchars($row['cat']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['brand']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['transmission']) . "</td>";
                                    echo "<td>
                                        <a href='editVehicle.php?id=" . htmlspecialchars($row['vid']) . "'>
                                            <button class='edit-btn'>Edit</button>
                                        </a>
                                        <a href='deleteVehicle.php?id=" . htmlspecialchars($row['vid']) . "'>
                                            <button class='delete-btn'>Delete</button>
                                        </a>
                                    </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5'>No vehicles available.</td></tr>";
                            }

                            $conn->close();
                            ?>
                        </tbody>
                    </table>

                    <h3>Add New Vehicle</h3>
                    <form action="vehicle.php" method="post" id="addVehicleForm">
                        <div class="input-fields">
                            <input type="text" id="categoryInput" name="category-input" placeholder="Enter Category" required>
                            <input type="text" name="brand-input" placeholder="Enter Brand" required>
                            <input type="text" name="transmission-input" placeholder="Enter Transmission" required>
                            <button type="submit" id="add-row-btn">Add Vehicle</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2024 Vehicle Rental System. All rights reserved.</p>
        <div class="social-links">
            <a href="https://www.facebook.com"><img src="images/pic4.png" alt="Facebook" /></a>
            <a href="https://www.instagram.com"><img src="images/pic6.jpg" alt="Instagram" /></a>
            <a href="https://www.linkedin.com"><img src="images/pic5.png" alt="LinkedIn" /></a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function redirectToLogin() {
         window.location.href = '/Vehicle Rental System/login.html';
    }

    let vehicleCount = 0;

        document.getElementById('addVehicleForm').addEventListener('submit', function(event) {
            event.preventDefault(); 

            const category = document.getElementById('categoryInput').value;

            if (category) {
                vehicleCount++;
                
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td>${vehicleCount}</td> <!-- New Count -->
                    <td>${category}</td>
                    <td>${document.querySelector('input[name="brand-input"]').value}</td>
                    <td>${document.querySelector('input[name="transmission-input"]').value}</td>
                    <td>
                        <button class='edit-btn'>Edit</button>
                        <button class='delete-btn'>Delete</button>
                    </td>
                `;
                
              
                document.getElementById('vehicleTableBody').appendChild(newRow);

                
                this.submit();
            } else {
                alert('Please enter a category!');
            }
        });
    </script>

</body>
</html>
