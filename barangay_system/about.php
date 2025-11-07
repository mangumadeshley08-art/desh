<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | Report Ka!</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(rgba(0, 74, 173, 0.9), rgba(0, 74, 173, 0.9)),
                url('https://www.elmhurst.edu/wp-content/uploads/2020/02/what-is-community-health-illustration.jpg') no-repeat center center/cover;
    min-height: 100vh;
    margin: 0;
    color: #fff;
    overflow-y: auto;
}

/* ===== Header ===== */
header {
    display: flex;
    justify-content: center;
    align-items: center;
    background: rgba(255, 255, 255, 0.15);
    padding: 15px 20px;
    backdrop-filter: blur(10px);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 10;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

header h2 {
    margin: 0;
    font-size: 24px;
    letter-spacing: 1px;
    color: #fff;
}

/* ===== Content ===== */
.container {
    text-align: center;
    max-width: 900px;
    margin: 140px auto 50px;
    background: rgba(255, 255, 255, 0.15);
    padding: 40px;
    border-radius: 20px;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

.container h1 {
    font-size: 36px;
    margin-bottom: 30px;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 2px;
}

/* ===== Sections ===== */
.section {
    margin-bottom: 50px;
}

.section h2 {
    color: #9ff9a1;
    font-size: 28px;
    margin-bottom: 15px;
    text-transform: uppercase;
}

.section p {
    font-size: 18px;
    line-height: 1.7;
    color: #f3f3f3;
    max-width: 750px;
    margin: 0 auto;
}

/* ===== Contact Section ===== */
.contact {
    text-align: center;
    margin-top: 40px;
}

.contact h2 {
    font-size: 26px;
    color: #9ff9a1;
    margin-bottom: 10px;
}

.contact p {
    font-size: 16px;
    line-height: 1.6;
}

/* ===== Back Button ===== */
.back-btn {
    display: inline-block;
    margin-top: 35px;
    background: #ffc107;
    border: none;
    padding: 12px 30px;
    border-radius: 30px;
    color: #000;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.back-btn:hover {
    background: #ffca2c;
    transform: scale(1.05);
}
</style>
</head>
<body>

<header>
    <h2>Report Ka!</h2>
</header>

<div class="container">
    <h1>About Us</h1>

    <div class="section">
        <h2>Purpose</h2>
        <p>
            The objective of <strong>Report Ka!</strong> is to provide residents with a fast and accessible way to report
            local issues. Assisting barangay officials to identify, prioritize, and mitigate minor issues faster.
            It encourages civic engagement, giving citizens the opportunity to participate in governance
            and improve the overall quality of life through quicker responsive actions.
        </p>
    </div>

    <div class="section">
        <h2>Mission</h2>
        <p>
            Our mission is to bridge the communication gap between residents and barangay officials.
            By empowering citizens to report minor but impactful issues, we aim to create a more
            connected, proactive, and transparent community.
        </p>
    </div>

    <div class="section">
        <h2>Vision</h2>
        <p>
            To build a responsive, digital-first barangay system that promotes trust,
            accountability, and community participation — making every voice heard and every concern addressed promptly.
        </p>
    </div>

    <div class="contact">
        <h2>Contact Us</h2>
        <p>Email: sanjosereportka@gmail.com<br>
        Phone: +63 912 345 6789<br>
        Address: San Jose Barangay Hall, Gonzaga, cagayan</p>
    </div>

    <button class="back-btn" onclick="location.href='login_choice.php'">← Back to Home</button>
</div>

</body>
</html>
