<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>XEEDGE GAMES - Home</title>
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
      background-size: cover;
      background-attachment: fixed;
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

    .hero {
      text-align: center;
      margin-top: 100px;
      padding: 50px 20px;
      background-color: rgba(0, 0, 0, 0.6);
      border-radius: 20px;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
    }

    .hero h1 {
      font-size: 48px;
      font-family: 'norris';
      color: gold;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 20px;
      line-height: 1.5;
    }

    .hero a {
      margin-top: 20px;
      display: inline-block;
      background-color: gold;
      color: black;
      text-decoration: none;
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: bold;
      transition: transform 0.2s ease;
    }

    .hero a:hover {
      transform: scale(0.95);
    }


    .featured {
      max-width: 1100px;
      margin: 60px auto;
      padding: 20px;
      text-align: center;
    }

    .featured h2 {
      font-size: 36px;
      color: gold;
      margin-bottom: 30px;
      font-family: 'norris';
    }

    .game-cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .card {
      width: 280px;
      background-color: rgba(0, 0, 0, 0.7);
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }

    .card h3 {
      padding: 15px;
      font-size: 20px;
      font-family: 'norris';
    }

    .card:hover {
      background-color: gold;
      color: black;
      transform: scale(1.05);
    }


    .highlight {
    background-color: rgba(0, 0, 0, 0.6);
    max-width: 1000px;
    margin: 60px auto;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    }

    .features {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
    }

    .feature-box {
      background-color: rgba(255, 215, 0, 0.1);
      color: gold;
      padding: 15px 25px;
      border: 1px solid gold;
      border-radius: 10px;
      font-weight: bold;
      transition: all 0.2s ease;
    }

    .feature-box:hover {
      background-color: gold;
      color: black;
      transform: scale(1.05);
    }


    .events {
      background-color: rgba(0, 0, 0, 0.6);
      max-width: 800px;
      margin: 60px auto;
      padding: 30px;
      border-radius: 15px;
      text-align: center;
    }

    .events ul {
      list-style: none;
      padding: 0;
      font-size: 18px;
      line-height: 1.8;
    }


    .cta {
      background-color: rgba(255, 215, 0, 0.1);
      max-width: 1000px;
      margin: 60px auto;
      padding: 40px;
      border-radius: 20px;
      text-align: center;
    }

    .cta h2 {
      font-size: 32px;
      color: gold;
      margin-bottom: 10px;
    }

    .cta p {
      font-size: 18px;
      margin-bottom: 20px;
    }

    .cta a {
      background-color: gold;
      display: inline-block;
      color: black;
      padding: 12px 24px;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
    }

    .cta a:hover {
      transform: scale(0.95);
      
    }

    /* ========== Responsive Styles ========== */

@media (max-width: 1024px) {
  .hero h1 {
    font-size: 36px;
  }

  .hero p {
    font-size: 18px;
  }

  .featured h2,
  .highlight h2,
  .events h2,
  .cta h2 {
    font-size: 28px;
  }

  .card {
    width: 220px;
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

  .hero {
    padding: 30px 15px;
    margin-top: 60px;
  }

  .hero h1 {
    font-size: 30px;
  }

  .hero p {
    font-size: 16px;
  }

  .featured h2 {
    font-size: 24px;
  }

  .game-cards {
    flex-direction: column;
    gap: 20px;
    align-items: center;
  }

  .highlight .features {
    flex-direction: column;
  }

  .events ul {
    font-size: 16px;
  }

  .cta p {
    font-size: 16px;
  }

  .card {
    width: 90%;
  }
}


@media (max-width: 480px) {
  .logo img {
    width: 80px;
  }

  .hero h1 {
    font-size: 26px;
  }

  .hero p {
    font-size: 14px;
  }

  .menu a {
    font-size: 18px;
  }

  .login input,
  #LoginButton {
    font-size: 14px;
    padding: 6px 10px;
  }

  .cta h2 {
    font-size: 24px;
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

  <div class="hero">
    <h1>Welcome to XEEDGE GAMES</h1>
    <p>Level up your gaming experience with our latest titles, thriving community, and nonstop action. Are you ready to play?</p>
    <a href="{{url('/download')}}">Get Started</a>
  </div>

  <div class="featured">
    <h2>🔥 Featured Games</h2>
    <div class="game-cards">
      <div class="card">
        <h3>🃏 Shadow Drift</h3>
      </div>
      <div class="card">
        <h3>🤺 Cyber Clash</h3>
      </div>
      <div class="card">
        <h3>🔫 Battle Ground Zero</h3>
      </div>
    </div>
  </div>


  <div class="highlight">
    <h2>✨ Why Play XEEDGE?</h2>
    <div class="features">
      <div class="feature-box">🎯 Competitive Ranked Matches</div>
      <div class="feature-box">💬 Real-time Voice Chat</div>
      <div class="feature-box">🏆 Weekly Leaderboard Prizes</div>
      <div class="feature-box">👥 Global Clans and Teams</div>
      <div class="feature-box">🎮 Cross-Platform Gameplay</div>
    </div>
  </div>


  <div class="events">
    <h2>📅 Upcoming Events</h2>
    <ul>
      <li><strong>July 20:</strong> Season 5 Launch Party - New skins, new maps!</li>
      <li><strong>August 1:</strong> Community Tournament - $1,000 prize pool!</li>
      <li><strong>Weekly:</strong> Developer Live Q&A every Friday night.</li>
    </ul>
  </div>

  <div class="cta">
    <h2>🎉 Join Our Gaming Community</h2>
    <p>Be part of something epic! Meet fellow players, get exclusive rewards, and shape the future of XEEDGE.</p>
    <a href="community.html">Join Now</a>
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
