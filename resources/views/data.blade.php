<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Data</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Family Members</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Family ID</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Date of Birth</th>
            </tr>
        </thead>
        <tbody id="table-body">
            <tr><td colspan="5">Loading...</td></tr>
        </tbody>
    </table>

    <script>
        fetch('api-data')
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('table-body');
                tbody.innerHTML = ''; // Clear the "Loading..." row

                data.forEach(member => {
                    // Format date to YYYY-MM-DD if it includes a timestamp
                    const dob = member.date_of_birth ? member.date_of_birth.split('T')[0] : '';

                    tbody.innerHTML += `
                        <tr>
                            <td>${member.id}</td>
                            <td>${member.family_id}</td>
                            <td>${member.full_name}</td>
                            <td>${member.gender}</td>
                            <td>${dob}</td>
                        </tr>
                    `;
                });
            })
            .catch(error => {
                console.error('Error fetching data:', error);
                document.getElementById('table-body').innerHTML = 
                    '<tr><td colspan="5">Failed to load data.</td></tr>';
            });
    </script>
</body>
</html>
