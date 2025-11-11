<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About - XEEDGE GAMES</title>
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

    #LoginButton{
      padding: 6px 12px;
      background-color: gold;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      font-family: 'norris';
    }

    #LoginButton:hover{
      transform: scale(0.95);
      transition: transform 0.2s ease;
    }

    .about-section {
      max-width: 900px;
      margin: 100px auto;
      background-color: rgba(0, 0, 0, 0.7);
      padding: 30px;
      border-radius: 15px;
      text-align: center;
      font-family: 'norris', Arial, sans-serif;
    }

    .about-section h1 {
      color: gold;
      font-size: 40px;
      margin-bottom: 20px;
    }

    .about-section p {
      font-size: 18px;
      line-height: 1.6;
    }

    /* ========== Responsive Styles ========== */

@media (max-width: 1024px) {
  .about-section {
    padding: 25px;
    margin: 80px auto;
  }

  .about-section h1 {
    font-size: 32px;
  }

  .about-section p {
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

  .about-section {
    margin: 60px 20px;
    padding: 20px;
  }

  .about-section h1 {
    font-size: 28px;
  }

  .about-section p {
    font-size: 16px;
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

  .about-section h1 {
    font-size: 24px;
  }

  .about-section p {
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

  <div class="about-section">
    <h1>About XEEDGE GAMES</h1>
    <p>
      XEEDGE GAMES is a passionate gaming community and platform committed to delivering thrilling gaming experiences and building a strong community of gamers worldwide. 
      Our goal is to create immersive digital worlds, foster competitive and casual gameplay, and support players through quality content and innovation.
    </p>
    <p>
      Whether you're a pro gamer, a casual enthusiast, or just getting started, XEEDGE GAMES has something for you. 
      Join our community today and take your gaming experience to the next level.
    </p>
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
