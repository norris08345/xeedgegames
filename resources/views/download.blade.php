<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Download - XEEDGE GAMES</title>
  <link rel="shortcut icon" href="images/WEB LOGO.png" type="image/x-icon">

  <style>
    @font-face {
      font-family: 'norris';
      src: url('fonts/HandelGo.ttf');
    }

    body {
      margin: 0;
      padding: 0;
      background: url('../image/Desktop-gaming-backgrounds-1080p-dosh-tosh.jpg');
      background-repeat: no-repeat;
      background-size: cover;
      font-family: Arial, sans-serif;
      color: white;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 50px;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .logo img {
      width: 100px;
    }

    .menu ul {
      display: flex;
      gap: 20px;
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .menu a {
      text-decoration: none;
      color: aliceblue;
      font-size: 20px;
      font-weight: bold;
      font-family: 'norris';
    }

    .menu a:hover {
      color: gold;
    }

    .login {
      display: flex;
      gap: 8px;
      align-items: center;
      font-family: 'norris';
    }

    .login input[type="text"],
    .login input[type="password"] {
      padding: 5px 10px;
      border-radius: 5px;
      border: 1px solid white;
      background-color: rgb(59, 59, 59);
      color: white;
    }

    #LoginButton {
      padding: 6px 12px;
      background-color: gold;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      font-family: 'norris';
    }

    #LoginButton:hover {
      transform: scale(0.95);
      transition: transform 0.2s ease;
    }

    .download-section {
      max-width: 1000px;
      margin: 100px auto;
      background-color: rgba(0, 0, 0, 0.7);
      padding: 30px;
      border-radius: 15px;
      font-family: 'norris', Arial, sans-serif;
      text-align: center;
    }

    .download-section h1 {
      font-size: 40px;
      color: gold;
      margin-bottom: 20px;
    }

    .download-section p {
      font-size: 18px;
      line-height: 1.6;
      margin-bottom: 30px;
    }

    .download-buttons a {
      display: inline-block;
      background-color: gold;
      color: black;
      text-decoration: none;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      margin: 10px;
      transition: transform 0.2s ease-in-out;
    }

    .download-buttons a:hover {
      transform: scale(0.95);
      background-color: rgb(218, 181, 0);
    }

    /* ========== Responsive Styles ========== */

@media (max-width: 1024px) {
  .download-section {
    margin: 80px auto;
    padding: 25px;
  }

  .download-section h1 {
    font-size: 32px;
  }

  .download-section p {
    font-size: 17px;
  }
}


@media (max-width: 768px) {
  .header {
    flex-direction: column;
    align-items: flex-start;
    padding: 15px 20px;
  }

  .menu ul {
    flex-direction: column;
    gap: 10px;
    width: 100%;
    margin-top: 10px;
  }

  .login {
    flex-direction: column;
    align-items: flex-start;
    gap: 5px;
    width: 100%;
    margin-top: 10px;
  }

  .login input[type="text"],
  .login input[type="password"],
  #LoginButton {
    width: 100%;
    box-sizing: border-box;
  }

  .download-section {
    margin: 60px 20px;
    padding: 20px;
  }

  .download-section h1 {
    font-size: 28px;
  }

  .download-section p {
    font-size: 16px;
  }

  .download-buttons a {
    display: block;
    width: 100%;
    box-sizing: border-box;
    margin: 10px 0;
  }

  footer div,
  footer p {
    text-align: center;
  }
}


@media (max-width: 480px) {
  .logo img {
    width: 80px;
  }

  .menu a {
    font-size: 18px;
  }

  .login input,
  #LoginButton {
    font-size: 14px;
    padding: 6px 10px;
  }

  .download-section h1 {
    font-size: 24px;
  }

  .download-section p {
    font-size: 15px;
  }

  footer {
    font-size: 14px;
  }

  footer a {
    display: block;
    margin: 5px 0;
  }
}


  
  </style>
</head>
<body>
  <div class="header">
    <div class="logo">
      <img src="image/WEB LOGO.png" alt="Logo" />
    </div>

    <div class="menu">
      <ul>
        <li><a href="{{url('/home')}}">Home</a></li>
        <li><a href="{{url('/about')}}">About</a></li>
        <li><a href="{{url('/community')}}">Community</a></li>
        <li><a href="{{url('/support')}}">Support</a></li>
        <li><a href="{{url('/download')}}">Download</a></li>
      </ul>
    </div>

    <div class="login">
      <input type="text" placeholder="Username" />
      <input type="password" placeholder="Password" />
      <input type="submit" value="Login" id="LoginButton" />
    </div>
  </div>

  <div class="download-section">
    <h1>Download XEEDGE GAMES</h1>
    <p>
      Get the latest version of XEEDGE GAMES and start your adventure today! Select your platform below to begin downloading.
    </p>
    <div class="download-buttons">
      <a href="#">Download for Windows</a>
      <a href="#">Download for Android</a>
      <a href="#">Download for iOS</a>
    </div>
  </div>

<footer style="background-color: rgba(0, 0, 0, 0.8); padding: 30px 20px; text-align: center; font-family: 'norris';">
  <div style="color: gold; font-size: 24px; margin-bottom: 10px;">XEEDGE GAMES</div>
  <p style="color: #ccc; margin: 8px 0;">Level Up. Play More. Conquer Always.</p>
  <p style="color: #aaa; font-size: 14px;">&copy; 2025 XEEDGE GAMES. All rights reserved.</p>
  <div style="margin-top: 10px;">
    <a href="#" style="color: gold; margin: 0 10px; text-decoration: none;">Facebook</a>
    <a href="#" style="color: gold; margin: 0 10px; text-decoration: none;">Discord</a>
    <a href="#" style="color: gold; margin: 0 10px; text-decoration: none;">Contact</a>
  </div>
</footer>

</body>
</html>
