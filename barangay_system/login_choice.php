<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barangay System | Home</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

/* ===== Body ===== */
body {
    font-family: 'Poppins', sans-serif;
    background: url('https://www.elmhurst.edu/wp-content/uploads/2020/02/what-is-community-health-illustration.jpg') no-repeat center center/cover;
    height: 100vh;
    margin: 0;
    color: #fff;
    overflow: hidden;
}

/* ===== Header ===== */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(0, 74, 173, 0.95); /* solid blue header */
    padding: 15px 30px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 10;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

header h2 {
    margin: 0;
    font-size: 22px;
    letter-spacing: 1px;
    color: #ffc107; /* yellow text */
}

header button {
    background: #ffc107;
    border: none;
    padding: 10px 20px;
    border-radius: 25px;
    color: #000;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

header button:hover {
    background: #e0b500;
}

/* ===== Welcome Section ===== */
.container {
    text-align: center;
    position: absolute;
    top: 52%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;
    max-width: 600px;
}

.welcome-card {
    background: rgba(0, 74, 173, 0.9); /* solid/semi-solid blue */
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
}

.welcome-card h1 {
    font-size: 34px;
    margin-bottom: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #ffc107; /* yellow text */
    text-shadow: 0 2px 4px rgba(0,0,0,0.4);
}

.welcome-card p {
    font-size: 16px;
    line-height: 1.6;
    color: #f0f0f0; /* light text for readability */
}

/* ===== About Button ===== */
.btn-about {
    margin-top: 25px;
    background: #ffc107;
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    color: #000;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-about:hover {
    background: #e0b500;
    transform: scale(1.05);
}
</style>
</head>
<body>

<header>
    <h2>Barangay System</h2>
    <button onclick="location.href='register.php'">Sign Up</button>
</header>

<div class="container">
    <div class="welcome-card">
        <h1>Welcome to Barangay System Portal</h1>
        <p>Empowering communities through efficient barangay management.<br>
        Access records, handle resident requests, and monitor health programs seamlessly.</p>
        <button class="btn-about" onclick="location.href='about.php'">About Us</button>
    </div>
</div>

</body>
</html>
