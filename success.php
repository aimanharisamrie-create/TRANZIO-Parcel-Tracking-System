<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Success</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #f5f7fa;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  .popup-bg {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .popup-card {
    background: #fff;
    border-radius: 14px;
    padding: 30px 40px;
    width: 350px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    animation: fadeIn 0.3s ease;
  }

  @keyframes fadeIn {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
  }

  .checkmark {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #28a745;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 15px;
  }

  .checkmark svg {
    width: 40px;
    height: 40px;
    stroke: #fff;
    stroke-width: 4;
    fill: none;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  .popup-card h2 {
    margin: 0 0 10px;
    font-weight: 600;
    color: #333;
  }

  .popup-card p {
    color: #666;
    margin-bottom: 25px;
  }

  .ok-btn {
    background: #2b6eff;
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.25s;
  }

  .ok-btn:hover {
    background: #174ddc;
  }
</style>
</head>
<body>

<div class="popup-bg" id="successPopup">
  <div class="popup-card">
    <div class="checkmark">
      <svg viewBox="0 0 52 52">
        <path d="M14 27l7 7 17-17"></path>
      </svg>
    </div>
    <h2>Registration Successful!</h2>
    <p>Your account has been created successfully.</p>
    <button class="ok-btn" onclick="closePopup()">OK</button>
  </div>
</div>

<script>
  function closePopup() {
    // Hide popup and redirect (optional)
    document.getElementById('successPopup').style.display = 'none';
    window.location.href = 'index.php'; // redirect to login page
  }
</script>

</body>
</html>
