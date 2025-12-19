<!DOCTYPE html>
<html lang="az">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coming Soon</title>
  <style>
    body {
      background: linear-gradient(to right, #78BA47, #f2fcfe);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #333;
    }

    .container {
      background: white;
      padding: 50px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    h1 {
      font-size: 48px;
      margin-bottom: 20px;
    }

    .countdown {
      display: flex;
      justify-content: center;
      gap: 30px;
      font-size: 28px;
    }

    .countdown div {
      background: #f0f0f0;
      padding: 20px;
      border-radius: 10px;
      min-width: 80px;
    }

    .label {
      font-size: 14px;
      color: #666;
      margin-top: 5px;
    }
  </style>
</head>
<body>
  <div class="container">
    <img src="{{ asset('/dist/img/logo.png') }}" alt="Logo" class="logo" width="120">
	<h1>Tezliklə Xidmətinizdəyik</h1>
    <div class="countdown">
      <div>
        <div id="days">10</div>
        <div class="label">Gün</div>
      </div>
      <div>
        <div id="hours">0</div>
        <div class="label">Saat</div>
      </div>
      <div>
        <div id="minutes">0</div>
        <div class="label">Dəqiqə</div>
      </div>
      <div>
        <div id="seconds">0</div>
        <div class="label">Saniyə</div>
      </div>
    </div>
  </div>

  <script>
    // BURADA TARİXİ DƏYİŞƏ BİLƏRSƏN (format: il, ay-1, gün, saat, dəqiqə, saniyə)
    const launchDate = new Date(2025, 7, 15, 12, 0, 0); // 15 avqust 2025, saat 12:00

    function updateCountdown() {
      const now = new Date();
      const diff = launchDate - now;

      if (diff <= 0) {
        document.querySelector(".container").innerHTML = "<h1>Tezliklə!</h1>";
        return;
      }

      const days = Math.floor(diff / (1000 * 60 * 60 * 24));
      const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
      const minutes = Math.floor((diff / (1000 * 60)) % 60);
      const seconds = Math.floor((diff / 1000) % 60);

      document.getElementById("days").textContent = days;
      document.getElementById("hours").textContent = hours;
      document.getElementById("minutes").textContent = minutes;
      document.getElementById("seconds").textContent = seconds;
    }

    setInterval(updateCountdown, 1000);
    updateCountdown(); // İlk dəfə dərhal göstər
  </script>

</body>
</html>