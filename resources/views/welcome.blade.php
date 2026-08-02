<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>School Management System</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* Background Image */
    body {
      min-height: 100vh;
      background-image: url("{{ asset('assets2/css/img/figure/login-bg.jpg') }}");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
    }

    /* Logo & Heading Animation */
    .hero {
      text-align: center;
      margin-bottom: 40px;
      animation: fadeDown 1.2s ease forwards;
      opacity: 0;
    }
    .hero img {
      margin-bottom: 15px;
      animation: pulseLogo 2.5s infinite alternate;
    }
    .hero h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #fff;
      text-shadow: 1px 1px 6px rgba(0,0,0,0.5);
    }
    @keyframes fadeDown {
      from {opacity: 0; transform: translateY(-30px);}
      to {opacity: 1; transform: translateY(0);}
    }
    @keyframes pulseLogo {
      from {transform: scale(1);}
      to {transform: scale(1.08);}
    }

    /* Card Styling */
    .card {
      border-radius: 20px;
      backdrop-filter: blur(14px);
      background: rgba(255, 255, 255, 0.85);
      transition: all 0.4s ease;
      opacity: 0;
      transform: translateY(40px);
      animation: fadeUp 1s ease forwards;
    }
    .card:hover {
      transform: translateY(-12px) scale(1.05);
      box-shadow: 0 12px 35px rgba(0,0,0,0.25);
    }
    .icon {
      font-size: 3.5rem;
      margin-bottom: 20px;
      animation: bounceIcon 2s infinite;
    }
    @keyframes fadeUp {
      to {opacity: 1; transform: translateY(0);}
    }
    @keyframes bounceIcon {
      0%, 100% {transform: translateY(0);}
      50% {transform: translateY(-8px);}
    }

    /* Buttons */
    .btn-custom {
      border-radius: 50px;
      padding: 10px 24px;
      font-weight: 600;
      transition: all 0.3s;
    }
    .btn-custom:hover {
      transform: scale(1.08);
      box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    }

    /* Delay animations for cards */
    .card:nth-child(1) {animation-delay: 0.5s;}
    .card:nth-child(2) {animation-delay: 0.8s;}
    .card:nth-child(3) {animation-delay: 1.1s;}
  </style>
</head>
<body>
    <h1>Zenith</h1>
</body>
</html>
