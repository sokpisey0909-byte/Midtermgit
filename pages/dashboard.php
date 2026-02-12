<?php
    if(isset($_SESSION['user_id'])){
        echo $_SESSION['user_id'];
    }

    echo 'LEVEL: '. (isAdmin() ? 'ADMIN':'USER');
?>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h1>Dashboard</h1>
        <p>Welcome back  User 👋</p>
    </div>

    <div class="card-grid">
        <div class="dashboard-card">
            <h3>Profile</h3>
            <p>Manage your account information</p>
            <a href="?page=profile" class="card-btn">Open</a>
        </div>

        <div class="dashboard-card">
            <h3>logout</h3>
            <p>Do you want to logout?</p>
            <a href="?page=logout" class="card-btn">Open</a>
        </div>

       
    </div>

</div>

<style>
    /* Dashboard Container */
.dashboard-container {
    padding: 40px 60px;
    background-color: #ffffff;
    min-height: 100vh;
}

/* Header */
.dashboard-header h1 {
    color: #021420;
    margin-bottom: 5px;
}

.dashboard-header p {
    color: #555;
    margin-bottom: 30px;
}

/* Card Grid */
.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* Dashboard Card */
.dashboard-card {
    background: #7cb4f3;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(255, 255, 255, 0.05);
    transition: 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-5px);
}

/* Card Title */
.dashboard-card h3 {
    color: #1e3a8a;
    margin-bottom: 10px;
}

/* Card Text */
.dashboard-card p {
    font-size: 14px;
    color: #050505;
    margin-bottom: 15px;
}

/* Button */
.card-btn {
    display: inline-block;
    padding: 8px 15px;
    background: #0c0139;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

.card-btn:hover {
    opacity: 0.9;
}

</style>


