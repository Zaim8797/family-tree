
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Tree Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #263248;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #17243a;
            color: white;
            padding: 28px 20px;
            flex-shrink: 0;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .logo span {
            color: #60a5fa;
        }

        .nav-label {
            color: #91a0b6;
            font-size: 11px;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .nav-item {
            display: block;
            padding: 13px;
            margin-bottom: 8px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .nav-item.active,
        .nav-item:hover {
            background: #2d405e;
            color: white;
        }

        /* Main content */
        .main {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #8792a5;
            font-size: 13px;
            margin-top: 7px;
        }

        .profile {
            background: white;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 13px;
            border: 1px solid #e5e9f0;
        }

        /* Statistics */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e9edf3;
        }

        .stat-card p {
            color: #8994a6;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .stat-card h2 {
            font-size: 28px;
        }

        .stat-icon {
            font-size: 23px;
            margin-bottom: 15px;
        }

        /* Content panels */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e9edf3;
            margin-bottom: 20px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .panel-header h3 {
            font-size: 16px;
        }

        .panel-header span {
            font-size: 12px;
            color: #8994a6;
        }

        /* Search */
        .search {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #e1e6ee;
            border-radius: 8px;
            margin-bottom: 18px;
            outline: none;
            font-size: 13px;
        }

        .search:focus {
            border-color: #5487e8;
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            white-space: nowrap;
        }

        th {
            text-align: left;
            padding: 13px 10px;
            color: #8994a6;
            font-weight: 500;
            border-bottom: 1px solid #edf0f5;
        }

        td {
            padding: 15px 10px;
            border-bottom: 1px solid #f0f2f6;
        }

        .member {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 34px;
            height: 34px;
            background: #e5edff;
            color: #3766c3;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-weight: bold;
        }

        .status {
            background: #dcfce7;
            color: #15803d;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
        }

        /* Gender breakdown */
        .gender-item {
            margin-bottom: 22px;
        }

        .gender-info {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .progress {
            height: 8px;
            background: #edf0f5;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            border-radius: 10px;
        }

        .male-bar {
            background: #5487e8;
        }

        .female-bar {
            background: #e78ab2;
        }

        .loading {
            color: #8994a6;
            padding: 20px;
            text-align: center;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .logo {
                font-size: 14px;
                text-align: center;
            }

            .logo span,
            .nav-label {
                display: none;
            }

            .nav-item {
                font-size: 11px;
                text-align: center;
                padding: 12px 3px;
            }

            .main {
                padding: 18px 12px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .topbar h1 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">
            Family<span>Tree.</span>
        </div>

        <p class="nav-label">MENU</p>

        <a href="/" class="nav-item active">
            🏠 Dashboard
        </a>

        <a href="#" class="nav-item">
            👨‍👩‍👧 Family Members
        </a>

        <a href="#" class="nav-item">
            🌳 Family Tree
        </a>

        <a href="#" class="nav-item">
            ⚙ Settings
        </a>

    </aside>

    <!-- Main content -->
    <main class="main">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back! Here's your family overview.</p>
            </div>

            <div class="profile">
                👤 Family Admin
            </div>
        </header>

        <!-- Statistics -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">👨‍👩‍👧‍👦</div>
                <p>Total Family Members</p>
                <h2 id="total-members">-</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">👨</div>
                <p>Male Members</p>
                <h2 id="total-male">-</h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">👩</div>
                <p>Female Members</p>
                <h2 id="total-female">-</h2>
            </div>

        </section>

        <div class="content-grid">

            <!-- Family members table -->
            <section class="panel">

                <div class="panel-header">
                    <h3>Family Members</h3>
                    <span id="member-count">Loading...</span>
                </div>

                <input
                    type="text"
                    id="search"
                    class="search"
                    placeholder="Search family member..."
                >

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Relationship</th>
                                <th>Date of Birth</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody id="member-table">
                            <tr>
                                <td colspan="6" class="loading">
                                    Loading family data...
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>

            </section>

            <!-- Gender breakdown -->
            <section class="panel">

                <div class="panel-header">
                    <h3>Gender Overview</h3>
                </div>

                <div class="gender-item">

                    <div class="gender-info">
                        <span>Male</span>
                        <strong id="male-percentage">0%</strong>
                    </div>

                    <div class="progress">
                        <div
                            class="progress-bar male-bar"
                            id="male-progress"
                            style="width: 0%">
                        </div>
                    </div>

                </div>

                <div class="gender-item">

                    <div class="gender-info">
                        <span>Female</span>
                        <strong id="female-percentage">0%</strong>
                    </div>

                    <div class="progress">
                        <div
                            class="progress-bar female-bar"
                            id="female-progress"
                            style="width: 0%">
                        </div>
                    </div>

                </div>

                <hr style="border:0; border-top:1px solid #edf0f5; margin:25px 0">

                <div class="panel-header">
                    <h3>About This Dashboard</h3>
                </div>

                <p style="font-size:13px; color:#8994a6; line-height:1.7">
                    This dashboard displays family member information
                    retrieved from a Laravel API endpoint.
                </p>

            </section>

        </div>

    </main>

</div>

<script>

    let familyMembers = [];

    // Retrieve data from Laravel API
    async function getFamilyData() {

        const table = document.getElementById('member-table');

        try {

            const response = await fetch('/dashboard');

            if (!response.ok) {
                throw new Error('API request failed');
            }

            const result = await response.json();

            familyMembers = result.data;

            updateDashboard();

        } catch (error) {

            console.error('Error:', error);

            table.innerHTML = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 6;
            cell.className = 'error';
            cell.textContent = 'Unable to retrieve family data.';

            row.appendChild(cell);
            table.appendChild(row);

        }

    }

    // Update statistics and table
    function updateDashboard() {

        const total = familyMembers.length;

        const male = familyMembers.filter(
            member => member.gender === 'Male'
        ).length;

        const female = familyMembers.filter(
            member => member.gender === 'Female'
        ).length;

        document.getElementById('total-members').textContent = total;
        document.getElementById('total-male').textContent = male;
        document.getElementById('total-female').textContent = female;

        const malePercentage = total
            ? Math.round((male / total) * 100)
            : 0;

        const femalePercentage = total
            ? Math.round((female / total) * 100)
            : 0;

        document.getElementById('male-percentage').textContent =
            malePercentage + '%';

        document.getElementById('female-percentage').textContent =
            femalePercentage + '%';

        document.getElementById('male-progress').style.width =
            malePercentage + '%';

        document.getElementById('female-progress').style.width =
            femalePercentage + '%';

        renderTable(familyMembers);

    }

    // Display family members
    function renderTable(members) {

        const table = document.getElementById('member-table');

        table.innerHTML = '';

        document.getElementById('member-count').textContent =
            members.length + ' members';

        if (members.length === 0) {

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 6;
            cell.className = 'loading';
            cell.textContent = 'No family members found.';

            row.appendChild(cell);
            table.appendChild(row);

            return;
        }

        members.forEach(member => {

            const row = document.createElement('tr');

            const nameCell = document.createElement('td');

            const memberDiv = document.createElement('div');
            memberDiv.className = 'member';

            const avatar = document.createElement('div');
            avatar.className = 'avatar';

            avatar.textContent = member.full_name
                .split(' ')
                .slice(0, 2)
                .map(word => word[0])
                .join('')
                .toUpperCase();

            const name = document.createElement('span');
            name.textContent = member.full_name;

            memberDiv.appendChild(avatar);
            memberDiv.appendChild(name);
            nameCell.appendChild(memberDiv);

            row.appendChild(createCell(member.id));
            row.appendChild(nameCell);
            row.appendChild(createCell(member.gender));
            row.appendChild(createCell(member.relationship));
            row.appendChild(createCell(member.date_of_birth));

            const statusCell = document.createElement('td');

            const status = document.createElement('span');
            status.className = 'status';
            status.textContent = member.status;

            statusCell.appendChild(status);
            row.appendChild(statusCell);

            table.appendChild(row);

        });

    }

    // Create table cell safely
    function createCell(value) {

        const cell = document.createElement('td');

        cell.textContent = value ?? '';

        return cell;

    }

    // Search family members
    document.getElementById('search').addEventListener(
        'input',
        function () {

            const keyword = this.value.toLowerCase();

            const filteredMembers = familyMembers.filter(member =>
                member.full_name.toLowerCase().includes(keyword)
            );

            renderTable(filteredMembers);

        }
    );

    // Run when dashboard loads
    getFamilyData();

</script>

</body>
</html>
